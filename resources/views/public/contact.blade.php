@extends('public.layout')

@section('title', 'Kontak')

@section('content')
  <h1 class="text-3xl font-bold">Kontak</h1>
  <p class="mt-3 text-neutral-600">Yayasan Marta Peduli Sumba — Sumba Barat Daya, Nusa Tenggara Timur.</p>

  <div class="mt-8 max-w-2xl rounded-xl border border-neutral-200 bg-white p-6">
    @if ($address || $email || $phone)
      <dl class="grid gap-4">
        @if ($address)
          <div><dt class="text-sm font-semibold text-neutral-500">Alamat</dt><dd class="mt-1">{{ is_array($address) ? implode(' ', $address) : $address }}</dd></div>
        @endif
        @if ($email)
          <div><dt class="text-sm font-semibold text-neutral-500">Email</dt><dd class="mt-1"><a class="text-emerald-700 hover:underline" href="mailto:{{ is_array($email) ? ($email['value'] ?? '') : $email }}">{{ is_array($email) ? ($email['value'] ?? '') : $email }}</a></dd></div>
        @endif
        @if ($phone)
          <div><dt class="text-sm font-semibold text-neutral-500">Telepon / WhatsApp</dt><dd class="mt-1">{{ is_array($phone) ? ($phone['value'] ?? '') : $phone }}</dd></div>
        @endif
      </dl>
    @else
      <p class="text-neutral-600">Informasi kontak resmi (alamat, email, telepon) menunggu konfirmasi pengurus yayasan dan akan ditampilkan di sini setelah diterbitkan.</p>
    @endif
  </div>
@endsection
