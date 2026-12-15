<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityParticipant;
use App\Models\ActivityReport;
use App\Models\Beneficiary;
use App\Models\Document;
use App\Models\Employee;
use App\Models\PwaSyncRecord;
use App\Models\User;
use App\Models\Village;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PwaSyncController extends Controller
{
    /**
     * Login petugas lapangan → Sanctum token untuk API PWA.
     */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Email atau kata sandi salah.'], 401);
        }

        if (! $user->hasAnyRole(['super_admin', 'petugas_lapangan', 'staf_program', 'koordinator_program'])) {
            return response()->json(['message' => 'Akun ini tidak memiliki akses aplikasi lapangan.'], 403);
        }

        $token = $user->createToken('pwa-field', ['pwa-sync'])->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => ['id' => $user->getKey(), 'name' => $user->name],
        ]);
    }

    /**
     * Penugasan kegiatan milik petugas yang login (hanya miliknya).
     */
    public function assignments(Request $request): JsonResponse
    {
        $employeeIds = Employee::where('user_id', $request->user()->getKey())->pluck('id');

        $activities = Activity::query()
            ->whereHas('assignments', fn ($query) => $query->whereIn('employee_id', $employeeIds))
            ->with(['program:id,name', 'village:id,name'])
            ->orderBy('scheduled_at')
            ->get()
            ->map(fn (Activity $activity): array => [
                'id' => $activity->getKey(),
                'name' => $activity->name,
                'scheduled_at' => $activity->scheduled_at?->toIso8601String(),
                'program' => $activity->program?->name,
                'village' => $activity->village?->name,
                'status' => $activity->status,
            ]);

        return response()->json(['assignments' => $activities]);
    }

    public function villages(): JsonResponse
    {
        return response()->json([
            'villages' => Village::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Sinkronisasi batch dari PWA. Idempoten per client_id:
     * record yang sama dikirim ulang tidak pernah membuat data dobel.
     */
    public function sync(Request $request): JsonResponse
    {
        $data = $request->validate([
            'records' => ['required', 'array', 'min:1'],
            'records.*.client_id' => ['required', 'uuid'],
            'records.*.entity_type' => ['required', 'string', 'in:beneficiary,activity_participant,activity_report'],
            'records.*.entity_client_id' => ['nullable', 'string'],
            'records.*.payload' => ['required', 'array'],
        ]);

        $results = [];

        foreach ($data['records'] as $input) {
            $results[] = $this->processRecord($request, $input);
        }

        return response()->json(['results' => $results]);
    }

    /**
     * Unggah foto lapangan (multipart). Idempoten per client_id foto:
     * pengiriman ulang mengembalikan dokumen yang sama.
     */
    public function uploadPhoto(Request $request): JsonResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'uuid'],
            'file' => ['required', 'file', 'image', 'max:10240'],
            'entity_type' => ['required', 'string', 'in:beneficiary,activity_report,distribution,activity'],
            'entity_client_id' => ['nullable', 'string'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $existing = PwaSyncRecord::where('client_id', $data['client_id'])->first();

        if ($existing) {
            return response()->json([
                'client_id' => $existing->client_id,
                'status' => $existing->status,
                'document_id' => $existing->server_record_id,
            ]);
        }

        $path = $request->file('file')->store('pwa-photos', 'public');

        $document = Document::create([
            'title' => $data['caption'] ?? 'Foto Lapangan',
            'category' => 'Foto Lapangan',
            'file_path' => $path,
            'mime' => $request->file('file')->getMimeType(),
            'uploaded_by' => $request->user()->getKey(),
            'classification' => Document::CLASS_INTERNAL,
            'description' => 'Diunggah dari PWA lapangan. Jenis: '.$data['entity_type'].(($data['entity_client_id'] ?? null) ? ' ('.$data['entity_client_id'].')' : ''),
        ]);

        PwaSyncRecord::create([
            'client_id' => $data['client_id'],
            'user_id' => $request->user()->getKey(),
            'entity_type' => 'photo',
            'entity_client_id' => $data['entity_client_id'] ?? null,
            'payload_hash' => hash('sha256', $path),
            'payload' => ['caption' => $data['caption'] ?? null, 'entity_type' => $data['entity_type']],
            'status' => PwaSyncRecord::STATUS_SYNCED,
            'server_record_type' => $document->getMorphClass(),
            'server_record_id' => $document->getKey(),
            'synced_at' => now(),
        ]);

        return response()->json([
            'client_id' => $data['client_id'],
            'status' => 'synced',
            'document_id' => $document->getKey(),
            'path' => $path,
        ], 201);
    }

    /**
     * @param  array{client_id: string, entity_type: string, entity_client_id?: string|null, payload: array<string, mixed>}  $input
     * @return array{client_id: string, status: string, server_id: int|null, message: string|null}
     */
    private function processRecord(Request $request, array $input): array
    {
        $payloadHash = hash('sha256', json_encode($input['payload'], JSON_UNESCAPED_UNICODE) ?: '');

        $existing = PwaSyncRecord::where('client_id', $input['client_id'])->first();

        if ($existing) {
            // Replay idempoten: kembalikan hasil tersimpan, jangan proses ulang.
            return [
                'client_id' => $existing->client_id,
                'status' => $existing->status,
                'server_id' => $existing->server_record_id,
                'message' => $existing->error_message,
            ];
        }

        $record = PwaSyncRecord::create([
            'client_id' => $input['client_id'],
            'user_id' => $request->user()->getKey(),
            'entity_type' => $input['entity_type'],
            'entity_client_id' => $input['entity_client_id'] ?? null,
            'payload_hash' => $payloadHash,
            'payload' => $input['payload'],
            'status' => PwaSyncRecord::STATUS_SYNCING,
        ]);

        try {
            $server = DB::transaction(fn (): Model => match ($input['entity_type']) {
                'beneficiary' => $this->syncBeneficiary($input['payload']),
                'activity_participant' => $this->syncParticipant($input['payload']),
                'activity_report' => $this->syncReport($input['payload']),
                default => throw ValidationException::withMessages(['entity_type' => 'Jenis data tidak dikenal.']),
            });

            $record->update([
                'status' => PwaSyncRecord::STATUS_SYNCED,
                'server_record_type' => $server->getMorphClass(),
                'server_record_id' => $server->getKey(),
                'synced_at' => now(),
                'error_message' => null,
            ]);

            return [
                'client_id' => $record->client_id,
                'status' => PwaSyncRecord::STATUS_SYNCED,
                'server_id' => $server->getKey(),
                'message' => null,
            ];
        } catch (ValidationException $exception) {
            $message = collect($exception->errors())->flatten()->first() ?? 'Data tidak valid.';

            // Duplikasi NIK = konflik yang harus diputuskan koordinator, bukan kegagalan teknis.
            $status = str_contains((string) $message, 'NIK') && str_contains((string) $message, 'terdaftar')
                ? PwaSyncRecord::STATUS_CONFLICT
                : PwaSyncRecord::STATUS_FAILED;

            $record->update(['status' => $status, 'error_message' => $message]);

            return [
                'client_id' => $record->client_id,
                'status' => $status,
                'server_id' => null,
                'message' => $message,
            ];
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function syncBeneficiary(array $payload): Beneficiary
    {
        if (empty($payload['full_name'])) {
            throw ValidationException::withMessages(['full_name' => 'Nama penerima wajib diisi.']);
        }

        return Beneficiary::create([
            'full_name' => $payload['full_name'],
            'nik_encrypted' => $payload['nik'] ?? null,
            'birth_date' => $payload['birth_date'] ?? null,
            'gender' => $payload['gender'] ?? null,
            'village_id' => $payload['village_id'] ?? null,
            'address_detail' => $payload['address_detail'] ?? null,
            'household_size' => $payload['household_size'] ?? null,
            'verification_status' => 'belum_terverifikasi',
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function syncParticipant(array $payload): ActivityParticipant
    {
        if (empty($payload['activity_id'])) {
            throw ValidationException::withMessages(['activity_id' => 'Kegiatan wajib dipilih.']);
        }

        return ActivityParticipant::create([
            'activity_id' => $payload['activity_id'],
            'beneficiary_id' => $payload['beneficiary_id'] ?? null,
            'full_name' => $payload['full_name'] ?? null,
            'attendance' => $payload['attendance'] ?? 'hadir',
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function syncReport(array $payload): ActivityReport
    {
        if (empty($payload['activity_id'])) {
            throw ValidationException::withMessages(['activity_id' => 'Kegiatan wajib dipilih.']);
        }

        return ActivityReport::updateOrCreate(
            ['activity_id' => $payload['activity_id']],
            [
                'summary' => $payload['summary'] ?? null,
                'realization_amount' => $payload['realization_amount'] ?? 0,
                'status' => 'draft',
            ],
        );
    }
}
