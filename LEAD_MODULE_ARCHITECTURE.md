# Workorio Lead, External Lead & Webhook Module — Complete Architecture Reference

This document provides a complete, self-contained technical reference for the **Lead Webhook**, **External Leads**, and **Core Lead / Sales Pipeline** modules in **Workorio** (Laravel 12, multi-database per tenant).

---

## 1. Multi-Tenancy Context

Workorio uses a **separate-database-per-tenant** architecture:
- **Master DB (`mysql` connection):** `tenants`, `tenant_databases`, `user_tenant_map`, `jobs`, `sessions`.
- **Tenant DB (`tenant_{id}` connection, e.g., `workoriotriserv`):** All lead tables (`indiamartleads`, `external_lead_followups`, `sales_records`, `prospectuses`, `remarks`, `lead_assignment_logs`, `sales_status`, `sales_lead_sources`, `sales_products`, `sales_business_types`, `users`, `employees`).
- **Web/API Requests:** Switched automatically by `App\Http\Middleware\SetTenantDatabase` (via `session('tenant_id')` or `X-Tenant-ID` header).
- **Public Webhooks (no session/header):** Resolve tenant from the URL parameter (`{tenant}` = `tenants.id` or `tenants.tenant_code`) and call `TenantDatabaseService::setDefaultConnection($tenant->id)`.

---

## 2. End-to-End Flow

```mermaid
flowchart LR
    IM["IndiaMART Push API"] -->|"GET/POST /api/indiamart/webhook/{tenant}"| WH["IndiaMartWebhookController@handle"]
    WH -->|"switch tenant DB + dedupe unique_query_id"| TBL["indiamartleads"]
    WH -->|"in-app + email + WhatsApp greeting"| NOTIF["Active Sales Users & Lead"]
    TBL -->|"list / filter / followups / junk"| EXT["IndiaMartLeadsController"]
    EXT -->|"assign() / bulkAssign() DB transaction"| PROS["prospectuses"]
    EXT -->|"assign() / bulkAssign() DB transaction"| SR["sales_records"]
    EXT -->|"copy query_message + external followups"| REM["remarks"]
    MANUAL["Manual Web Form / Mobile API"] -->|"POST /savelead or POST /api/leads/add"| SLC["SalesLeadController / LeadApiController"]
    SLC --> SR
    SLC --> LOG["lead_assignment_logs"]
    SLC --> REM
    SR -->|"pipeline views, filters, reassignments, followups"| PIPE["MyLeads / AssignedLeads / TeamLeads / Followup / LeadGen"]
```

---

## 3. Database Schema (Exact Table & Column Names)

All tables below live in each **Tenant DB** (`tenant_{id}`).

### 3.1 `indiamartleads` (External / Webhook Leads Staging Table)
No Eloquent model; queried via `DB::table('indiamartleads')`.

| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `bigint(20) unsigned` | NO | PRI | `NULL` | Auto-increment PK |
| `unique_query_id` | `varchar(255)` | NO | UNI | `NULL` | Deduplication key from IndiaMART (`UNIQUE_QUERY_ID`) |
| `query_type` | `varchar(255)` | YES | MUL | `NULL` | Inquiry type (e.g. W, B, P) |
| `lead_source` | `varchar(100)` | YES | | `NULL` | Defaults to `'IndiaMART'` on webhook |
| `query_time` | `timestamp` | YES | MUL | `NULL` | Converted from `Asia/Kolkata` to UTC |
| `query_product_name` | `text` | YES | | `NULL` | Requested product name |
| `query_message` | `text` | YES | | `NULL` | Inquiry message/details |
| `query_mcat_name` | `varchar(255)` | YES | | `NULL` | IndiaMART category name |
| `sender_name` | `varchar(255)` | YES | | `NULL` | Contact person name |
| `sender_mobile` | `varchar(255)` | YES | MUL | `NULL` | Primary mobile |
| `sender_mobile_alt` | `varchar(255)` | YES | | `NULL` | Alternate mobile |
| `sender_email` | `varchar(255)` | YES | MUL | `NULL` | Primary email |
| `sender_email_alt` | `varchar(255)` | YES | | `NULL` | Alternate email |
| `sender_company` | `varchar(255)` | YES | | `NULL` | Company name |
| `sender_address` | `text` | YES | | `NULL` | Street address |
| `sender_city` | `varchar(255)` | YES | | `NULL` | City |
| `sender_state` | `varchar(255)` | YES | | `NULL` | State |
| `sender_pincode` | `varchar(255)` | YES | | `NULL` | Pincode |
| `sender_country_iso` | `varchar(255)` | YES | | `NULL` | Country ISO code |
| `sender_other_mobile` | `varchar(255)` | YES | | `NULL` | Other mobile |
| `sender_phone` | `varchar(255)` | YES | | `NULL` | Landline |
| `sender_phone_alt` | `varchar(255)` | YES | | `NULL` | Alternate landline |
| `receiver_mobile` | `varchar(255)` | YES | | `NULL` | Receiver number |
| `call_duration` | `varchar(255)` | YES | | `NULL` | Call duration (for call inquiries) |
| `subject` | `varchar(255)` | YES | | `NULL` | Inquiry subject |
| `company_name` | `varchar(255)` | YES | | `NULL` | Normalized company name |
| `product_name` | `varchar(255)` | YES | | `NULL` | Normalized product name |
| `district` | `varchar(255)` | YES | | `NULL` | District |
| `org_sender_glusr_usr_id` | `varchar(255)` | YES | | `NULL` | IndiaMART sender ID |
| `enrichment_id` | `varchar(255)` | YES | | `NULL` | Enrichment ID |
| `im_member_since` | `varchar(255)` | YES | | `NULL` | Member since |
| `enq_id` | `varchar(255)` | YES | | `NULL` | Enquiry ID |
| `enq_receiver_name` | `varchar(255)` | YES | | `NULL` | Enquiry receiver name |
| `enq_receiver_email` | `varchar(255)` | YES | | `NULL` | Enquiry receiver email |
| `enq_receiver_mobile` | `varchar(255)` | YES | | `NULL` | Enquiry receiver mobile |
| `status` | `enum('new','processing','converted','rejected','duplicate','Junk')` | NO | MUL | `'new'` | Staging status |
| `no_of_employees` | `int(11)` | NO | | `0` | Optional employee count |
| `remarks` | `longtext` | YES | | `NULL` | Staging remarks |
| `is_processed` | `tinyint(1)` | NO | MUL | `0` | `1` once assigned/converted to `sales_records` |
| `sales_record_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `sales_records.id` after conversion |
| `raw_data` | `longtext` | YES | | `NULL` | Raw JSON payload |
| `fetched_at` | `timestamp` | YES | | `NULL` | UTC timestamp when captured |
| `notes` | `text` | YES | | `NULL` | Internal notes |
| `junk_reason` | `varchar(255)` | YES | | `NULL` | Reason when marked `junk` |
| `created_at` | `timestamp` | YES | | `NULL` | |
| `updated_at` | `timestamp` | YES | | `NULL` | |
| `deleted_at` | `timestamp` | YES | | `NULL` | Soft delete timestamp |

### 3.2 `external_lead_followups`
Model: `App\Models\ExternalLeadFollowup`

| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `bigint(20) unsigned` | NO | PRI | `NULL` | Auto-increment PK |
| `lead_id` | `bigint(20) unsigned` | NO | | `NULL` | References `indiamartleads.id` |
| `user_id` | `bigint(20) unsigned` | YES | | `NULL` | Author `users.id` |
| `comment` | `text` | YES | | `NULL` | Follow-up comment (migrated to `remarks` on conversion) |
| `created_at` | `timestamp` | YES | | `NULL` | |
| `updated_at` | `timestamp` | YES | | `NULL` | |

### 3.3 `sales_records` (Core Leads / Sales Pipeline)
Model: `App\Models\SalesRecord` (`public $timestamps = false;`)

| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `bigint(20) unsigned` | NO | PRI | `NULL` | Auto-increment PK |
| `user_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | Assigned owner (`users.id`) |
| `leads_name` | `varchar(255)` | YES | | `NULL` | Lead / company / deal title |
| `contact_person` | `varchar(255)` | YES | | `NULL` | Primary contact name |
| `contact_number` | `varchar(100)` | YES | | `NULL` | Phone number |
| `address` | `text` | YES | | `NULL` | Address |
| `state_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `states.id` |
| `city_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `cities.id` |
| `email` | `varchar(255)` | YES | | `NULL` | Email address |
| `business_type_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `sales_business_types.id` |
| `lead_source_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `sales_lead_sources.id` |
| `status_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `sales_status.id` |
| `next_follow_up_date` | `date` | YES | | `NULL` | Scheduled next follow-up date |
| `products_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `sales_products.id` |
| `prospectus_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `prospectuses.id` |
| `customer_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `customers.id` (when converted to customer) |
| `updatedat` | `datetime` | YES | | `NULL` | Custom last-updated timestamp |
| `update_remark` | `varchar(255)` | YES | | `NULL` | Latest update remark summary |
| `status_update_remark` | `varchar(255)` | YES | | `NULL` | Latest status change remark |
| `status_updatedat` | `datetime` | YES | | `NULL` | Timestamp of last status change |
| `createdat` | `date` | YES | | `NULL` | Custom creation date |
| `ticket_value` | `bigint(20)` | YES | | `NULL` | Deal / ticket value |
| `website_link` | `varchar(255)` | YES | | `NULL` | Website URL |
| `created_at` | `timestamp` | YES | | `NULL` | DB timestamp |
| `updated_at` | `timestamp` | YES | | `NULL` | DB timestamp |

### 3.4 `prospectuses` (Prospect Master Records)
Model: `App\Models\Prospectus`

| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `bigint(20) unsigned` | NO | PRI | `NULL` | Auto-increment PK |
| `prospectus_name` | `varchar(255)` | NO | | `NULL` | Company / prospect name |
| `contact_person` | `varchar(100)` | YES | | `NULL` | Contact person |
| `contact_number` | `varchar(100)` | YES | | `NULL` | Phone |
| `address` | `text` | YES | | `NULL` | Address |
| `state_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `states.id` |
| `city_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `cities.id` |
| `email` | `varchar(100)` | YES | | `NULL` | Email |
| `business_type_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `sales_business_types.id` |
| `website_link` | `varchar(255)` | YES | | `NULL` | Website URL |
| `created_at` | `timestamp` | YES | | `NULL` | |
| `updated_at` | `timestamp` | YES | | `NULL` | |

### 3.5 `remarks` (Lead Follow-up History)
Model: `App\Models\Remark`

| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `bigint(20) unsigned` | NO | PRI | `NULL` | Auto-increment PK |
| `remark_date` | `date` | NO | | `NULL` | Date of remark |
| `remark` | `text` | NO | | `NULL` | Remark body |
| `sales_remark_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | FK to `sales_records.id` |
| `created_at` | `timestamp` | YES | | `NULL` | |
| `updated_at` | `timestamp` | YES | | `NULL` | |

### 3.6 `lead_assignment_logs` (Assignment Audit Trail)
Model: `App\Models\LeadAssignmentLog`

| Column | Type | Null | Key | Default | Notes |
|---|---|---|---|---|---|
| `id` | `bigint(20) unsigned` | NO | PRI | `NULL` | Auto-increment PK |
| `sales_record_id` | `bigint(20) unsigned` | NO | MUL | `NULL` | FK to `sales_records.id` |
| `from_user_id` | `bigint(20) unsigned` | YES | MUL | `NULL` | Previous owner (`NULL` on initial creation) |
| `to_user_id` | `bigint(20) unsigned` | NO | MUL | `NULL` | New owner (`users.id`) |
| `assigned_by` | `bigint(20) unsigned` | YES | MUL | `NULL` | Actor (`users.id`) |
| `remark` | `text` | YES | | `NULL` | Reason / note |
| `created_at` | `timestamp` | YES | | `NULL` | |
| `updated_at` | `timestamp` | YES | | `NULL` | |

### 3.7 Sales Lookup Tables
- **`sales_status`** (`App\Models\SalesStatus`): `id`, `status_name`, `created_at`, `updated_at`
- **`sales_lead_sources`** (`App\Models\SalesLeadSource`): `id`, `source_name`, `created_at`, `updated_at`
- **`sales_products`** (`App\Models\SalesProduct`): `id`, `product_name`, `created_at`, `updated_at`
- **`sales_business_types`** (`App\Models\SalesBusinessType`): `id`, `business_name`, `created_at`, `updated_at`

---

## 4. Models & Relationships (`app/Models/`)

- **`SalesRecord`** (`sales_records`):
  - `user()` → `belongsTo(User::class)`
  - `prospectus()` → `belongsTo(Prospectus::class)`
  - `status()` → `belongsTo(SalesStatus::class, 'status_id')`
  - `leadSource()` → `belongsTo(SalesLeadSource::class, 'lead_source_id')`
  - `product()` → `belongsTo(SalesProduct::class, 'products_id')`
  - `businessType()` → `belongsTo(SalesBusinessType::class, 'business_type_id')`
  - `state()` → `belongsTo(State::class)`
  - `city()` → `belongsTo(City::class)`
  - `remarks()` → `hasMany(Remark::class, 'sales_remark_id')`
- **`Prospectus`** (`prospectuses`)
- **`Remark`** (`remarks`, belongs to `SalesRecord` via `sales_remark_id`)
- **`LeadAssignmentLog`** (`lead_assignment_logs`, belongs to `SalesRecord` via `sales_record_id`)
- **`ExternalLeadFollowup`** (`external_lead_followups`, belongs to `indiamartleads` via `lead_id`)

---

## 5. Controllers & Routes Flow

### 5.1 Lead Webhooks
- **Laravel Webhook (`app/Http/Controllers/IndiaMartWebhookController.php`):**
  - `GET|POST /api/indiamart/webhook/{tenant}` → `handle()`
    - Resolves tenant (`id` or `tenant_code`) and switches DB via `TenantDatabaseService::setDefaultConnection($tenant->id)`.
    - Parses payload (`RESPONSE` list or single lead), converts `QUERY_TIME` (`Asia/Kolkata` → `UTC`), deduplicates on `unique_query_id`, inserts into `indiamartleads` (`status = 'new'`, `is_processed = 0`, `raw_data`).
    - Calls `processPostLeadActions()`: sends in-app `IndiaMartLeadNotification` + email `App\Mail\IndiaMartLeadNotification` to active `is_sales = 1` users, and sends WhatsApp greeting via `WhatsAppService::sendLeadGreeting()`.
  - `GET /software-setup/indiamart-settings` → `settingsView()` (displays tenant webhook URL).
- **Legacy Standalone Script (`public/indiamart_webhook.php`):** Direct core-PHP `mysqli` + `PHPMailer` + MSG91 script (superseded by the multi-tenant Laravel route above).

### 5.2 External Leads (`app/Http/Controllers/IndiaMartLeadsController.php`)
- **Web Routes (`/indiamart/*`) & Mobile API Routes (`/api/indiamart/*`):**
  - `index()` / `fetch()` — lists `is_processed = 0` and `status != 'junk'` leads with latest `external_lead_followups.comment`.
  - `summaryStats()` / `statusCounts()` / `filterOptions()` — KPIs and filter dropdowns.
  - `getFollowups()` / `storeFollowup()` — reads/writes `external_lead_followups`.
  - `junkIndex()` / `junkFetch()` / `junk()` / `bulkJunk()` / `junkRestore()` / `junkDelete()` — manages junk staging leads (cannot junk already-processed leads; permanent delete only allowed when `status = 'junk'`).
  - `assign()` / `bulkAssign()` — converts an external lead inside a DB transaction:
    1. Creates `Prospectus`
    2. Looks up `sales_status` (`Interested`), `sales_lead_sources` (`IndiaMART`), `sales_products`
    3. Creates `SalesRecord` (`next_follow_up_date = today`, `createdat = today`)
    4. Creates `Remark` from `query_message` / `no_of_employees` / `remarks` + migrates all `external_lead_followups`
    5. Updates `indiamartleads` (`status = 'converted'`, `is_processed = 1`, `sales_record_id = $salesRecord->id`).

### 5.3 Core Lead Creation & Management
- **Creation:**
  - `SalesLeadController@store` (`POST /savelead`) — validates input, creates `SalesRecord`, logs initial `LeadAssignmentLog`, creates initial `Remark`, and emails `is_sales = 1` + `is_new_lead_add_mail = 1` active users + creator + assignee via `App\Mail\NewLeadNotification`.
  - `Api\LeadApiController@store` (`POST /api/leads/add`) — mobile API equivalent.
- **Pipeline Views & Actions:**
  - `MyLeadsController` (`/myleads*`) — current user's leads, filters, summary stats, export, `reassignLead()`.
  - `AssignedLeadsController` — assigned leads view & management.
  - `TeamLeadsController` (`/teamleads*`) — team/manager lead visibility & filtering.
  - `FollowupController` (`/followup*`, `/sales-records`, `/filter`, `/filterdate`) — follow-up dashboard and date/status filtering.
  - `RemarkController` & `Api\RemarkApiController` — adding/listing remarks on `sales_records`.
  - `LeadGenerationController` (`/leadgen/my*`) & `Api\LeadGenApiController` (`/api/leadgen/*`) — leads generated by a user and reassignment.
  - `ProspectusController` & `Api\ProspectusApiController` (`/prospectus*`, `/api/prospects*`) — CRUD for `prospectuses`.
  - `SalesStatusController`, `SalesLeadSourceController`, `SalesProductController`, `SalesBusinessTypeController`, `SalesStateController`, `SalesCityController` — CRUD for lookup tables.
