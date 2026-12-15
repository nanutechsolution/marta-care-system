# SYSTEM ARCHITECTURE — MARTA CARE SYSTEM

## Gaya: modular monolith

Satu aplikasi Laravel 13 (PHP 8.4 lokal; kode menargetkan PHP ^8.3), Filament 5 untuk panel admin,
MySQL 8/InnoDB, Vite + Tailwind untuk aset, PWA untuk petugas lapangan (Fase 5).

```mermaid
flowchart TB
    PUB[Website Publik<br/>Blade + Livewire] --> APP
    ADM[Panel Admin Filament 5<br/>/admin] --> APP
    PWA[PWA Petugas Lapangan<br/>IndexedDB + Sync Queue] -->|API Sanctum| APP
    subgraph APP["Laravel — Modular Monolith"]
        CORE[Core: Settings, Audit, Documents]
        ORG[Organization & HR]
        GEO[Geographic]
        PROG[Programs & Activities]
        BEN[Beneficiaries]
        INV[Assistance & Inventory]
        FIN[Financial & Accounting<br/>double-entry, ISAK 35]
        PAR[Partners & Donors]
        ME[Monitoring & Evaluation]
        CMS[CMS]
        RPT[Reporting, Notifications, Queues]
        SYNC[PWA Sync endpoints]
    end
    APP --> DB[(MySQL 8 / InnoDB)]
    APP --> FS[(Storage: dokumen & foto)]
```

## Konvensi kode (berlaku sejak Fase 2, terverifikasi di scaffold)

- Domain logic → `app/Services/**`, `app/Actions/**` (sesuai kebutuhan nyata). Filament Resource hanya panel.
- Model → `app/Models`, Policy per model, Form Request hanya untuk jalur non-Filament yang butuh validasi eksplisit.
- Resource Filament API v5: actions `Filament\Actions\*`, layout `Filament\Schemas\*`, badge `TextColumn->badge()`
  (skill `laravel-filament` v2.1.0, diverifikasi ke dokumentasi resmi).
- RBAC: Spatie Permission + Filament Shield (diverifikasi: Shield 4.3.1 mendukung Filament ^5).
  Otorisasi di server via Policy; pembatasan program/wilayah/penugasan lewat scope di Policy/Service.
- Mutasi kritis dalam `DB::transaction`; uang `DECIMAL`; queue database untuk proses berat terjadwal.
- Audit trail: tabel `audit_logs` + `App\Services\Audit\AuditLogger` (Fase 2, sudah ada).
- Boost terpasang (`laravel/boost` dev) — alat bantu navigasi/docs, bukan pengganti test.

## Struktur folder target per domain

`app/Domains/{Core,Organization,HumanResources,Geographic,Programs,Activities,Beneficiaries,Assistance,Inventory,Financial,Accounting,Partners,Donors,Monitoring,Documents,Cms,PwaSync,Reporting,Notifications,Audit}`
— dibuat bertahap per fase modul, tidak dibuat sekaligus tanpa isi.

## Keputusan kunci

Lihat `ARCHITECTURE_DECISIONS.md` (ADR-001…012). Standar akuntansi ISAK 35 dan tahun fiskal Jan–Des
dikonfirmasi pengguna 15-12-2026; rincian di `ACCOUNTING_DESIGN.md`.
