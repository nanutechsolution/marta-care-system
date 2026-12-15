# DATABASE ERD — MARTA CARE SYSTEM (target Fase 3–6)

MySQL 8/InnoDB. PK default `bigint unsigned` auto-increment; tabel sync PWA memakai
`client_id` (UUID dari perangkat) sebagai kunci idempotency, bukan PK pengganti.
Soft delete hanya untuk entitas operasional yang butuh retensi; jurnal/ledger/audit **tidak** soft/hard delete
(hanya status). ERD ini mendahului migration per modul (Fase 3+).

```mermaid
erDiagram
    users ||--o{ model_has_roles : has
    roles ||--o{ role_has_permissions : grants
    permissions ||--o{ role_has_permissions : in
    divisions ||--o{ positions : contains
    employees }o--|| divisions : belongs
    volunteers }o--|| divisions : belongs
    provinces ||--o{ regencies : has
    regencies ||--o{ districts : has
    districts ||--o{ villages : has
    villages ||--o{ beneficiaries : has
    program_categories ||--o{ programs : categorizes
    programs ||--o{ program_indicators : measures
    programs ||--o{ activities : contains
    programs ||--o{ budgets : funded_by
    activities ||--o{ activity_assignments : assigns
    activities ||--o{ activity_participants : records
    activities ||--o{ distributions : distributes
    beneficiaries ||--o{ program_beneficiaries : receives
    beneficiaries ||--o{ distributions : receives
    warehouses ||--o{ stock_movements : holds
    assistance_items ||--o{ stock_movements : moves
    funds ||--o{ journal_lines : restricts
    accounts ||--o{ journal_lines : posts_to
    fiscal_years ||--o{ accounting_periods : contains
    journal_entries ||--o{ journal_lines : contains
    journal_entries ||--o{ documents : evidenced_by
    bank_accounts ||--o{ bank_reconciliations : reconciles
    partners ||--o{ cooperations : signs
    donors ||--o{ contributions : gives
    cooperations ||--o{ documents : filed_as
    programs ||--o{ monitoring_visits : monitored_by
    monitoring_visits ||--o{ findings : produces
    users ||--o{ audit_logs : acts
    pwa_sync_records }o--|| users : submitted_by
```

## Kelompok tabel

| Grup | Tabel utama |
|---|---|
| Identity & Access | `users`, `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` (Spatie — **sudah ada**) |
| Organization | `organization_profile`, `org_periods`, `divisions`, `positions`, `employees`, `volunteers` |
| Geographic | `provinces`, `regencies`, `districts`, `villages` (hierarki wilayah administratif) |
| Programs | `program_categories`, `programs`, `program_indicators`, `program_beneficiaries` |
| Activities | `activities`, `activity_assignments`, `activity_participants`, `activity_reports`, `activity_documents` |
| Beneficiaries | `beneficiaries`, `beneficiary_families`, `beneficiary_assessments`, `beneficiary_documents` |
| Assistance & Inventory | `assistance_categories`, `assistance_items`, `warehouses`, `stock_movements`, `distributions`, `distribution_items`, `distribution_proofs` |
| HR | `employee_assignments`, `attendances` |
| Accounting | `funds`, `accounts` (CoA), `fiscal_years`, `accounting_periods`, `cost_centers`, `budgets`, `budget_items`, `budget_revisions`, `bank_accounts`, `journal_entries`, `journal_lines`, `bank_reconciliations` |
| Partners & Donors | `partners`, `donors`, `cooperations`, `contributions` |
| Monitoring | `monitoring_plans`, `monitoring_visits`, `indicators` (indikator program), `findings`, `finding_followups` |
| Documents | `documents`, `document_versions`, `document_access` |
| CMS | `pages`, `posts`, `galleries`, `gallery_items`, `sliders` |
| PWA Sync | `pwa_sync_records` (client_id unique, status, payload hash, synced_at) |
| Audit & System | `audit_logs` (**sudah ada**), `settings` |

## Aturan integritas

- Uang: `DECIMAL(19,4)` untuk nilai jurnal/laporan; tidak memakai FLOAT.
- Unik: `accounts.code`, `journal_entries.journal_number` (+ periode), `pwa_sync_records.client_id`,
  `beneficiaries` NIK terenkripsi-hash untuk dedup (plain NIK tidak disimpan telanjang di kolom terindeks publik).
- FK dengan `restrictOnDelete` untuk jurnal/ledger; `nullOnDelete` hanya untuk relasi non-kritis (mis. `audit_logs.user_id`).
- Index pada semua FK, kolom status, dan filter tanggal yang dipakai Filter tabel Filament.
- Kolom audit standar: `created_by`, `updated_by` pada tabel transaksional; timestamps wajib.

Detail kolom per tabel: `DATA_DICTIONARY.md`.
