# DATA DICTIONARY — MARTA CARE SYSTEM

Konvensi umum: `id` bigint PK; FK `*_id` bigint unsigned; `created_at`/`updated_at` timestamps;
`created_by`/`updated_by` nullable FK users pada tabel transaksional; soft delete hanya bila disebut.
`DECIMAL(19,4)` untuk semua nilai uang. Enum disimpan sebagai string dengan konstanta/Enum PHP (TitleCase).

## Identity & Access (sudah terimplementasi Fase 2)

| Tabel | Field kunci | Catatan |
|---|---|---|
| `users` | `name, email(unique), password(hashed), email_verified_at` | + trait Spatie `HasRoles` |
| `roles`, `permissions` | `name + guard_name` unique | Spatie; diisi `RolesAndPermissionsSeeder` |
| `model_has_roles` dll | komposit PK | Relasi Spatie standar |
| `audit_logs` | `user_id?, auditable_type/id?, event, old_values(json), new_values(json), url, ip_address, user_agent` | Index `(auditable_type, auditable_id, created_at)` |

## Organization

| Tabel | Field kunci / unik | Soft del |
|---|---|---|
| `organization_profile` | `name, legal_name?, address?, established_year?, vision?, mission?` — semua nullable sampai terverifikasi | tidak |
| `org_history` | `year, title, description` | tidak |
| `divisions` | `name(unique), description` | ya |
| `positions` | `division_id FK, name, level` | ya |
| `org_periods` | `name, start_date, end_date` | tidak |
| `employees` | `user_id? FK, division_id FK, position_id FK, full_name, employment_status` | tidak (status nonaktif) |
| `volunteers` | `full_name, competencies(json), status` | tidak |

## Geographic

| Tabel | Field kunci / unik |
|---|---|
| `provinces` | `name, code?` |
| `regencies` | `province_id FK, name` |
| `districts` | `regency_id FK, name` |
| `villages` | `district_id FK, name, postal_code?` |

Data wilayah awal di-seed dari dataset kemendagri saat tersedia; tidak mengarang nama wilayah.

## Programs & Activities

| Tabel | Field kunci / unik | Status |
|---|---|---|
| `program_categories` | `name(unique), description` | — |
| `programs` | `category_id, code(unique), name, period_start, period_end, pic_employee_id FK, funding_source, status(draft/pending/approved/active/closed)` | soft |
| `program_indicators` | `program_id FK, name, target_value(decimal), unit, type(output/outcome)` | — |
| `activities` | `program_id FK, name, scheduled_at, village_id FK, latitude/longitude?, status` | soft |
| `activity_assignments` | `activity_id FK, employee_id FK, role` unique pasangan | — |
| `activity_participants` | `activity_id FK, beneficiary_id FK? / full_name(draft lapangan), attendance` | — |
| `activity_reports` | `activity_id FK unique, summary, realization_amount(decimal), approved_by?, status` | — |

## Beneficiaries (data pribadi — minimasi wajib)

| Tabel | Field kunci | Catatan |
|---|---|---|
| `beneficiaries` | `full_name, nik_hash(unique, untuk dedup), nik_encrypted?, birth_date?, gender?, village_id FK, address_detail, verification_status, household_size?` | NIK tidak disimpan plain; lihat `SECURITY_DESIGN.md` |
| `beneficiary_families` | `beneficiary_id FK, relation, full_name` | hanya bila perlu |
| `beneficiary_assessments` | `beneficiary_id FK, assessed_by FK, assessment(json), assessed_at` | — |
| `program_beneficiaries` | `program_id FK, beneficiary_id FK` unique pasangan | riwayat program |
| `beneficiary_documents` | `beneficiary_id FK, document_id FK, type` | hak akses via dokumen |

## Assistance & Inventory

| Tabel | Field kunci / unik |
|---|---|
| `assistance_categories` | `name(unique), unit` |
| `assistance_items` | `category_id FK, code(unique), name, unit` |
| `warehouses` | `name(unique), village_id?, address?` |
| `stock_movements` | `item_id FK, warehouse_id FK, type(in/out/adjustment), qty(decimal), reference_type/id, moved_at, recorded_by FK` — tidak diedit; koreksi = movement baru |
| `distributions` | `activity_id FK, beneficiary_id FK, distributed_at, distributed_by FK, status, proof_document_id?` unique (activity,beneficiary) |
| `distribution_items` | `distribution_id FK, item_id FK, qty` |

Stok akhir = agregasi `stock_movements`; tidak menyimpan kolom stok terpisah sebagai sumber kebenaran.

## Accounting (ISAK 35)

| Tabel | Field kunci / unik |
|---|---|
| `funds` | `code(unique), name, restriction(without/with restriction), status` — dana terikat vs tidak terikat |
| `accounts` (CoA) | `code(unique), name, type(asset/liability/net_asset/revenue/expense), normal_balance, parent_id?, is_postable` |
| `fiscal_years` | `year(unique), start_date, end_date` — default Jan–Des (dikonfirmasi pengguna) |
| `accounting_periods` | `fiscal_year_id FK, month, start_date, end_date, is_closed` unique (fiscal_year, month) |
| `cost_centers` | `code(unique), name` (program/divisi sebagai cost center) |
| `budgets` / `budget_items` / `budget_revisions` | `program_id, fiscal_year_id, account_id, amount, revision_of?` — versi revisi tidak menimpa |
| `bank_accounts` | `bank_name, account_number_masked, fund_id FK` |
| `journal_entries` | `journal_number(unique per periode), entry_date, period_id FK, fund_id FK, cost_center_id?, description, status(draft/posted/reversed), posted_by/at?, reversal_of_id?, created_by` |
| `journal_lines` | `journal_entry_id FK, account_id FK, debit(decimal), credit(decimal)` — validasi: tepat satu diisi; jumlah per jurnal seimbang |
| `bank_reconciliations` | `bank_account_id FK, period_id FK, statement_balance, book_balance, reconciled_by/at` unique pasangan |

## Partners, Donors, Monitoring, Documents, CMS, PWA

| Tabel | Field kunci |
|---|---|
| `partners` | `name(unique), type, contact_person, mou_document_id?` |
| `donors` | `name, type(individual/institution), contact` |
| `cooperations` | `partner_id FK, program_id?, title, start_date, end_date, mou_document_id?` |
| `contributions` | `donor_id FK, fund_id FK, amount, received_at, journal_entry_id?` |
| `monitoring_plans` | `program_id FK, scheduled_at, assigned_to FK` |
| `monitoring_visits` | `plan_id FK, visited_at, village_id FK, notes, photos(json document ids)` |
| `findings` | `visit_id FK, description, severity, status` + `finding_followups(description, due_at, done_at?)` |
| `documents` | `title, category, file_path, mime, uploaded_by FK, classification(public/internal/confidential)` |
| `document_versions` | `document_id FK, version, file_path, created_by FK` |
| `document_access` | `document_id FK, role/user, access_level` (opsional bila classification cukup) |
| `pages/posts/galleries/gallery_items` | CMS: `slug(unique), title, body, status(draft/published), published_at?` |
| `pwa_sync_records` | `client_id(uuid, unique), user_id FK, entity_type, entity_client_id, payload_hash, status(draft/pending/syncing/synced/conflict/failed), server_record_id?, error_message?, synced_at?` |

## System

| Tabel | Field kunci |
|---|---|
| `settings` | `key(unique), value(json)` — pengaturan yayasan (data publik terverifikasi masuk sini secara aman) |
| `roles/permissions` | lihat Identity di atas |
