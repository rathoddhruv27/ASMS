# ASMS — Society / Apartment Management System
## Complete Working Flow & Technical Architecture Document

> **Version:** 1.0.0 · **Framework:** Laravel 13.x (PHP 8.3+) · **DB Default:** SQLite (dev) / MySQL (production) · **Frontend:** Blade + TailwindCSS v4 + Vite · **DataTables:** yajra/laravel-datatables-oracle ^13.1
>
> *This document is the **authoritative technical reference** for this project. All future development must be consistent with the patterns, naming conventions, roles, business rules, and module responsibilities documented here.*

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Technology Stack](#2-technology-stack)
3. [High-Level Architecture](#3-high-level-architecture)
4. [User Roles & Permissions Matrix](#4-user-roles--permissions-matrix)
5. [Application Entry Flow](#5-application-entry-flow)
6. [Module Descriptions](#6-module-descriptions)
   - [6.1 Super Admin](#61-super-admin)
   - [6.2 Society Admin](#62-society-admin)
   - [6.3 Society Setup](#63-society-setup)
   - [6.4 Resident Portal / Mobile App](#64-resident-portal--mobile-app)
   - [6.5 Visitor Management](#65-visitor-management)
   - [6.6 Staff & Attendance](#66-staff--attendance)
   - [6.7 Maintenance Billing](#67-maintenance-billing)
   - [6.8 Complaint Management](#68-complaint-management)
   - [6.9 Facility Booking](#69-facility-booking)
   - [6.10 Notice Board & Communication](#610-notice-board--communication)
   - [6.11 Parking Management](#611-parking-management)
   - [6.12 Accounting & Finance](#612-accounting--finance)
   - [6.13 Vendor Management](#613-vendor-management)
   - [6.14 Document Management](#614-document-management)
   - [6.15 Reports & Dashboards](#615-reports--dashboards)
   - [6.16 Notifications](#616-notifications)
   - [6.17 Third-Party Integrations](#617-third-party-integrations)
   - [6.18 User Experience (All Users)](#618-user-experience-all-users)
7. [End-to-End Process Flows (Mermaid)](#7-end-to-end-process-flows-mermaid)
8. [Sequence Diagrams](#8-sequence-diagrams)
9. [Database Schema Design](#9-database-schema-design)
10. [Request Lifecycle](#10-request-lifecycle)
11. [API Interactions & Integration Points](#11-api-interactions--integration-points)
12. [Error Handling Strategy](#12-error-handling-strategy)
13. [Validation Rules Reference](#13-validation-rules-reference)
14. [Folder Structure](#14-folder-structure)
15. [Naming Conventions](#15-naming-conventions)
16. [Coding Patterns & Best Practices](#16-coding-patterns--best-practices)
17. [Edge Cases & Business Rules](#17-edge-cases--business-rules)
18. [Assumptions & Known Gaps](#18-assumptions--known-gaps)
19. [Glossary](#19-glossary)
20. [Developer Notes & Onboarding Guide](#20-developer-notes--onboarding-guide)

---

## 1. Project Overview

**ASMS (Society / Apartment Management System)** is a multi-tenant, role-based web application built on **Laravel 13** designed to digitize the complete operations of residential housing societies and apartment complexes. It serves as a centralized platform bridging Super Admins, Society Admins, Staff, and Residents through one unified dashboard.

### Core Value Propositions

| # | Benefit |
|---|---------|
| 1 | Better security & visitor tracking |
| 2 | Timely maintenance & issue resolution |
| 3 | Online payments & financial transparency |
| 4 | Paperless management |
| 5 | Real-time reports & insights |
| 6 | Stronger community engagement |
| 7 | Saves time, cost & effort |

### Scope

The system covers **20 functional areas**: Society setup, Resident portal, Visitor management, Staff & attendance, Maintenance billing, Complaint management, Facility booking, Notice board, Parking, Accounting & Finance, Vendor management, Document management, Reports & dashboards, Notifications, Third-party integrations, and more.

---

## 2. Technology Stack

| Layer | Technology | Version |
|-------|-----------|---------|
| **Backend Framework** | Laravel | ^13.8 |
| **PHP** | PHP | ^8.3 |
| **ORM** | Eloquent ORM | (Laravel built-in) |
| **Frontend Bundler** | Vite + laravel-vite-plugin | ^8.0 / ^3.1 |
| **CSS Framework** | TailwindCSS v4 | ^4.0.0 |
| **Template Engine** | Blade | (Laravel built-in) |
| **Server-side Tables** | yajra/laravel-datatables-oracle | ^13.1 |
| **Authentication** | Laravel Auth (session-based) | built-in |
| **Queue System** | Laravel Queues | built-in |
| **Job Monitoring** | Laravel Pail (log tailing) | ^1.2.5 |
| **Database (Dev)** | SQLite | (file-based) |
| **Database (Prod)** | MySQL / MariaDB | 8.0+ |
| **Cache / Session** | Database / Redis | configurable |
| **Testing** | PHPUnit | ^12.5 |
| **Font** | Instrument Sans (Bunny Fonts via Vite) | 400/500/600 |
| **Payment Gateway** | Razorpay / Stripe | TBD |
| **SMS Gateway** | Configurable (e.g., Twilio/MSG91) | TBD |
| **Biometric/QR** | Hardware SDK integration | TBD |
| **Cloud Storage** | AWS S3 / Local | configurable |

### Key Dev Scripts

```bash
# Full dev server (PHP + Queue + Logs + Vite concurrently)
composer run dev

# Run tests
composer run test

# Initial project setup
composer run setup

# Laravel Artisan commands
php artisan serve
php artisan migrate
php artisan queue:listen --tries=1 --timeout=0
php artisan pail --timeout=0   # Real-time log tailing
```

---

## 3. High-Level Architecture

```mermaid
graph TB
    subgraph "External Users"
        SA[Super Admin]
        SOA[Society Admin]
        MGR[Manager]
        ACC[Accountant]
        SG[Security Guard]
        MS[Maintenance Staff]
        RES[Resident / Owner / Tenant]
        VIS[Visitor - Limited Access]
    end

    subgraph "ASMS Platform - Laravel 13"
        subgraph "Entry Layer"
            LB[Load Balancer / Web Server]
            AUTH[Auth Middleware]
            RBAC[Role-Based Access Control]
        end

        subgraph "Application Core"
            WEB[Web Routes - routes/web.php]
            CTRL[Controllers]
            SVC[Service Layer]
            MODEL[Eloquent Models]
            JOBS[Queue Jobs]
            NOTIFY[Notification System]
        end

        subgraph "Modules"
            MOD1[Society Setup]
            MOD2[Resident Portal]
            MOD3[Visitor Mgmt]
            MOD4[Staff and Attendance]
            MOD5[Billing]
            MOD6[Complaints]
            MOD7[Facility Booking]
            MOD8[Notice Board]
            MOD9[Parking]
            MOD10[Accounting]
            MOD11[Vendor Mgmt]
            MOD12[Documents]
            MOD13[Reports]
        end

        subgraph "Data Layer"
            DB[(MySQL / SQLite)]
            CACHE[(Redis / DB Cache)]
            STORAGE[File Storage S3/Local]
        end
    end

    subgraph "Third-Party Services"
        PAY[Razorpay / Stripe]
        SMS[SMS Gateway]
        EMAIL[Email Service SMTP]
        BIO[Biometric / QR Devices]
        CLOUD[Cloud Storage]
        PUSH[Push Notifications FCM]
        WA[WhatsApp API]
    end

    SA --> LB
    SOA --> LB
    RES --> LB
    VIS --> LB

    LB --> AUTH
    AUTH --> RBAC
    RBAC --> WEB
    WEB --> CTRL
    CTRL --> SVC
    SVC --> MODEL
    MODEL --> DB
    CTRL --> JOBS
    JOBS --> NOTIFY
    NOTIFY --> EMAIL
    NOTIFY --> SMS
    NOTIFY --> PUSH
    NOTIFY --> WA
    SVC --> STORAGE
    SVC --> PAY
    SVC --> BIO
    MODEL --> CACHE
```

### Multi-Tenancy Pattern

> **Assumption:** Each "Society" is a tenant. The `societies` table acts as the tenant anchor. All related data is scoped via `society_id` foreign keys and middleware-level tenant injection. Super Admin operates across all societies; Society Admin is scoped to their single society.

---

## 4. User Roles & Permissions Matrix

### Role Hierarchy

```mermaid
graph LR
    SUPER["Super Admin - Platform-wide"]
    ADMIN["Society Admin - Society-scoped"]
    MGR["Manager - Operational"]
    ACC["Accountant - Finance"]
    SG["Security Guard - Entry/Exit"]
    MS["Maintenance Staff - Assigned Tasks"]
    RES["Resident - Owner/Tenant"]
    VIS["Visitor - Limited"]

    SUPER --> ADMIN
    ADMIN --> MGR
    ADMIN --> ACC
    ADMIN --> SG
    ADMIN --> MS
    ADMIN --> RES
    RES --> VIS
```

### Permissions Table

| Module | Super Admin | Society Admin | Manager | Accountant | Security Guard | Maintenance Staff | Resident | Visitor |
|--------|:-----------:|:-------------:|:-------:|:----------:|:--------------:|:-----------------:|:--------:|:-------:|
| Society CRUD | YES | NO | NO | NO | NO | NO | NO | NO |
| Manage Subscriptions | YES | NO | NO | NO | NO | NO | NO | NO |
| Society Setup (Towers/Flats) | YES | YES | PARTIAL | NO | NO | NO | NO | NO |
| User & Role Management | YES | YES | NO | NO | NO | NO | NO | NO |
| Resident Portal (own) | NO | NO | NO | NO | NO | NO | YES | NO |
| Visitor Management | YES | YES | YES | NO | YES | NO | PRE-APPROVE | VIEW PASS |
| Staff & Attendance | YES | YES | YES | NO | NO | OWN ONLY | NO | NO |
| Maintenance Billing | YES | YES | PARTIAL | YES | NO | NO | VIEW/PAY | NO |
| Complaints | YES | YES | YES | NO | NO | ASSIGNED | RAISE | NO |
| Facility Booking | YES | YES | YES | NO | NO | NO | YES | NO |
| Notice Board | YES | YES | PARTIAL | NO | NO | NO | READ | NO |
| Parking Management | YES | YES | YES | NO | VISITOR | NO | VIEW OWN | NO |
| Accounting & Finance | YES | YES | NO | YES | NO | NO | OWN BILLS | NO |
| Vendor Management | YES | YES | YES | PAYMENTS | NO | NO | NO | NO |
| Document Management | YES | YES | YES | PARTIAL | NO | NO | READ | NO |
| Reports & Dashboards | YES | YES | PARTIAL | FINANCIAL | NO | NO | NO | NO |
| System Settings | YES | YES | NO | NO | NO | NO | NO | NO |

---

## 5. Application Entry Flow

```mermaid
flowchart TD
    START([User opens ASMS URL]) --> LOGIN[Login Page]
    LOGIN --> CRED{Valid Credentials?}
    CRED -- No --> ERR[Show Error and Retry]
    ERR --> LOGIN
    CRED -- Yes --> ROLE{Determine Role}

    ROLE -- Super Admin --> SA_DASH[Super Admin Dashboard - All Societies View]
    ROLE -- Society Admin --> SOA_DASH[Society Admin Dashboard - Society-Scoped View]
    ROLE -- Manager --> MGR_DASH[Manager Dashboard]
    ROLE -- Accountant --> ACC_DASH[Accountant Dashboard]
    ROLE -- Security Guard --> SG_DASH[Security Dashboard - Visitor Check-In/Out]
    ROLE -- Maintenance Staff --> MS_DASH[Staff Task Dashboard]
    ROLE -- Resident --> RES_DASH[Resident Portal]

    SA_DASH --> SA_MODULES["Manage Societies | Create Society | Manage Subscription | Manage Admins | System Settings | Overall Reports"]
    SOA_DASH --> SOA_MODULES["Manage Society Profile | Manage Users and Roles | Configure Modules | Manage Settings | View Society Dashboard"]
    SOA_MODULES --> SETUP[Society Setup Module]
    SETUP --> SETUP_ITEMS["Towers/Blocks | Floors | Flats/Units | Parking Slots | Staff Management | Maintenance Charges"]
    SETUP_ITEMS --> RESIDENT_PORTAL[Resident Portal / Mobile App]
```

---

## 6. Module Descriptions

### 6.1 Super Admin

**Scope:** Platform-wide. Operates across all registered societies.

**Responsibilities:**
- Create and manage societies (tenants)
- Assign and revoke subscriptions (plans/billing)
- Create/manage Society Admin accounts
- Configure global system settings
- View aggregated reports across all societies

**Key Routes (planned):**
```
GET  /super-admin/dashboard
GET  /super-admin/societies
POST /super-admin/societies
GET  /super-admin/societies/{id}/admins
POST /super-admin/admins
GET  /super-admin/reports
GET  /super-admin/settings
```

**Database Tables:** `societies`, `subscriptions`, `users` (role: super_admin), `system_settings`

---

### 6.2 Society Admin

**Scope:** Single society. Reports to Super Admin.

**Responsibilities:**
- Manage society profile (name, address, registration number)
- Create and manage users within their society (assign roles)
- Enable/disable modules per society need
- Manage society-level settings (charges, notifications config)
- View the society's comprehensive dashboard

**Key Routes (planned):**
```
GET  /admin/dashboard
GET  /admin/society/profile
PUT  /admin/society/profile
GET  /admin/users
POST /admin/users
PUT  /admin/users/{id}/role
GET  /admin/settings
PUT  /admin/settings
GET  /admin/modules
PUT  /admin/modules/{module}/toggle
```

**Database Tables:** `societies`, `users`, `roles`, `permissions`, `role_user`, `society_settings`, `modules`

---

### 6.3 Society Setup

**Scope:** Performed by Society Admin. One-time foundational configuration.

**Sub-components:**

| Sub-Module | Description | Key Fields |
|------------|-------------|------------|
| **Towers/Blocks** | Define physical blocks/wings | tower_name, code, floors_count |
| **Floors** | Map floors within each tower | tower_id, floor_number, flat_count |
| **Flats/Units** | Individual residential units | floor_id, flat_number, type, owner_id, tenant_id |
| **Parking Slots** | Parking space inventory | slot_number, type (2W/4W), assigned_flat_id |
| **Staff Management** | Add operational staff | name, role, department, joining_date, biometric_id |
| **Maintenance Charges** | Configure billing templates | charge_type, amount, frequency, applicable_to |

**Setup Flow:**

```mermaid
flowchart LR
    A[Add Tower/Block] --> B[Add Floors]
    B --> C[Add Flats/Units]
    C --> D[Assign Residents]
    D --> E[Assign Parking]
    E --> F[Configure Maintenance Charges]
    F --> G[Society is Operational]
```

---

### 6.4 Resident Portal / Mobile App

**Scope:** Accessible to Residents (Owners & Tenants). The primary end-user interface.

**Dashboard Sections:**

| Section | Description |
|---------|-------------|
| **Dashboard** | Overview of dues, notices, complaints, visitors |
| **My Profile** | Personal details, contact, KYC documents |
| **Family Members** | Add/manage family members tied to flat |
| **My Flat & Vehicles** | Flat details, vehicle registration (parking) |
| **Notices** | Read announcements and circulars |
| **My Payments** | View bills, pay maintenance, payment history |
| **Complaints** | Raise, track, and rate complaints |
| **Bookings** | Book society facilities |
| **Visitors** | Pre-approve visitors, view visitor history |
| **Polls** | Participate in community polls & voting |

**Business Rules:**
- A Resident may be an Owner OR Tenant of a flat; both can access the portal
- A flat can have multiple family members linked to one primary resident
- Vehicle numbers must be unique across the society
- Residents see only their own data (bills, visitors, complaints)

---

### 6.5 Visitor Management

**Complete Flow:**

```mermaid
sequenceDiagram
    participant R as Resident
    participant ASMS as ASMS System
    participant V as Visitor
    participant SG as Security Guard

    R->>ASMS: Pre-approve visitor (name, phone, expected time)
    ASMS->>V: Send QR Code / OTP via SMS/WhatsApp
    V->>SG: Arrive at gate, show QR/OTP
    SG->>ASMS: Scan QR / Enter OTP for Check-In
    ASMS->>ASMS: Validate pass (active and not expired)
    ASMS->>SG: Access Granted - Flat No. and Resident Name
    ASMS->>R: Push notification: Visitor checked in
    Note over V,SG: Visitor is on premises
    SG->>ASMS: Record Check-Out
    ASMS->>ASMS: Log duration, update visitor log
    ASMS->>R: Push notification: Visitor has left
```

**Key Business Rules:**
- A visitor pass has a configurable expiry (e.g., 24-48 hours)
- Multiple-visit passes can be issued (e.g., housemaid, recurring delivery)
- Security Guard can manually enter visitor details if resident has not pre-approved
- Visitor history is permanently stored and searchable
- Unregistered visitors without a pass require manual resident confirmation via call/SMS

**Database Tables:** `visitors`, `visitor_passes`, `visitor_logs`, `visitor_check_ins`

---

### 6.6 Staff & Attendance

**Complete Flow:**

```mermaid
flowchart TD
    ADD[Add Staff - Security, Maintenance, Others] --> ROLE_SHIFT[Assign Roles and Shifts]
    ROLE_SHIFT --> CHECKIN{Check-In Method}
    CHECKIN -- Biometric --> BIO[Biometric Machine Tap]
    CHECKIN -- Mobile --> MOB[Mobile App Check-In]
    CHECKIN -- Manual --> MAN[Security Guard Manual Entry]
    BIO & MOB & MAN --> RECORD[Record Attendance Timestamp]
    RECORD --> CHECKOUT[Staff Checks Out]
    CHECKOUT --> CALC[Calculate Hours Worked]
    CALC --> REPORT[Attendance Reports - Daily / Monthly / Shift-wise]
```

**Key Business Rules:**
- Staff biometric ID must be unique
- Late arrival threshold is configurable (e.g., grace period of 15 mins)
- Overtime calculation based on shift duration
- Monthly attendance impacts salary processing in Accounting module
- Staff can have multiple roles (e.g., Security Guard + Maintenance)

**Database Tables:** `staff`, `staff_roles`, `shifts`, `attendance_logs`, `attendance_reports`

---

### 6.7 Maintenance Billing

**Complete Flow:**

```mermaid
flowchart TD
    SETUP_CHARGES[Admin Configures Maintenance Charge Heads] --> BILLING_CYCLE[Define Billing Cycle - Monthly / Quarterly / Annual]
    BILLING_CYCLE --> CREATE_HEADS[Create Maintenance Heads - Maintenance Fee, Water, Slab, etc.]
    CREATE_HEADS --> GENERATE[Generate Monthly Bills For All Active Flats]
    GENERATE --> SEND_BILL[Send Bill to Residents - Email / App / SMS]
    SEND_BILL --> PAYMENT{Payment Mode}
    PAYMENT -- Online --> PG[Payment Gateway - Razorpay / Stripe]
    PAYMENT -- Cash/Cheque --> MANUAL_PAY[Record Manual Payment]
    PG --> WEBHOOK[Webhook Callback - Payment Confirmed]
    WEBHOOK & MANUAL_PAY --> RECEIPT[Generate Receipt]
    RECEIPT --> LEDGER[Update Ledger / Accounting]
    LEDGER --> OVERDUE{Due Date Passed?}
    OVERDUE -- Yes --> PENALTY[Apply Late Fee / Penalty]
    OVERDUE -- No --> DONE[Payment Complete]
    PENALTY --> REMINDER[Send Reminder Notification]
```

**Maintenance Charge Heads (examples):**
- Monthly Maintenance
- Water Charges (flat rate or meter-based)
- Sinking Fund
- Repair & Maintenance Fund
- Parking Charges
- Clubhouse / Gym Usage
- Festival/Event Charges

**Database Tables:** `maintenance_heads`, `maintenance_bills`, `bill_items`, `payments`, `receipts`, `late_fees`

---

### 6.8 Complaint Management

**Complaint Lifecycle:**

```mermaid
stateDiagram-v2
    [*] --> Open : Resident Raises Complaint
    Open --> Assigned : System Auto-assigns or Admin Assigns to Staff
    Assigned --> InProgress : Staff Acknowledges
    InProgress --> Resolved : Staff Marks Resolved
    Resolved --> Closed : Resident Confirms Resolution
    Resolved --> Reopened : Resident Disputes Resolution
    Reopened --> InProgress : Reassigned
    Closed --> [*]
    Open --> Escalated : SLA Breach or No Action
    Escalated --> Assigned : Admin Escalates
```

**SLA Rules:**
- Plumbing: 24 hours
- Electrical: 4 hours (safety critical)
- Cleaning: 48 hours
- General: 72 hours
- Escalation triggers notification to Society Admin on SLA breach

**Database Tables:** `complaints`, `complaint_categories`, `complaint_assignments`, `complaint_updates`, `complaint_ratings`

---

### 6.9 Facility Booking

**Complete Flow:**

```mermaid
sequenceDiagram
    participant R as Resident
    participant ASMS as ASMS System
    participant ADM as Admin

    R->>ASMS: View Available Facilities
    R->>ASMS: Select Date and Time Slot
    ASMS->>ASMS: Check slot availability
    alt Slot Available
        R->>ASMS: Submit Booking Request
        ASMS->>ADM: Notify admin of booking request
        ADM->>ASMS: Approve or Reject Booking
        ASMS->>R: Notification: Booking Confirmed or Rejected
        ASMS->>ASMS: Block slot in calendar
    else Slot Not Available
        ASMS->>R: Show alternative slots
    end
```

**Business Rules:**
- One resident can book a maximum of N slots per month (configurable)
- Advance booking window is configurable (e.g., 7 days ahead)
- Cancellation policy: Cancel up to X hours before, or forfeit deposit
- Some facilities may require a security deposit
- Admin can block facility for maintenance periods

**Database Tables:** `facilities`, `facility_time_slots`, `bookings`, `booking_deposits`

---

### 6.10 Notice Board & Communication

**Flow:**

```mermaid
flowchart TD
    ADM_CREATE[Admin Creates Notice - Title, Body, Category, Target Audience] --> AUDIENCE{Target Audience}
    AUDIENCE -- All Members --> ALL[Send to All]
    AUDIENCE -- Specific Block --> BLOCK[Filter by Tower/Block]
    AUDIENCE -- Specific Residents --> SPECIFIC[Select Residents]
    ALL & BLOCK & SPECIFIC --> CHANNEL{Delivery Channel}
    CHANNEL -- App --> PUSH_NOT[Push Notification + In-App]
    CHANNEL -- Email --> EMAIL[Email Notification]
    CHANNEL -- SMS --> SMS_NOT[SMS Notification]
    PUSH_NOT & EMAIL & SMS_NOT --> DELIVERED[Delivered]
    DELIVERED --> POLLS[Can attach Poll or Voting to Notice]
    POLLS --> VOTE_RESULT[View Poll Results]
```

**Notice Categories:** General, Emergency, Event, Maintenance, Finance, Legal, AGM, Rule Change

**Database Tables:** `notices`, `notice_recipients`, `notice_reads`, `polls`, `poll_options`, `poll_votes`, `announcements`

---

### 6.11 Parking Management

```mermaid
flowchart TD
    INVENTORY[Admin Creates Parking Inventory - Slots, Type 2W/4W, Level] --> ASSIGN[Assign Parking Slot to Flat]
    ASSIGN --> RESIDENT_VIEW[Resident Views Assigned Slot]
    ASSIGN --> VISITOR_PARK[Visitor Parking - Temporary Slot Allocation]
    VISITOR_PARK --> SG_ASSIGN[Security Guard Assigns Visitor Slot]
    SG_ASSIGN --> TIME_LOG[Log Entry and Exit Time]
    TIME_LOG --> HISTORY[Parking History Report]
    RESIDENT_VIEW --> REPORTS[Parking Reports - Occupancy, Violations]
```

**Business Rules:**
- A flat can have multiple parking slots (as per purchase/allotment)
- Visitor parking is tracked separately with time-based logging
- Parking violations (unauthorized parking) can be reported
- Society can enable/disable paid parking charges

**Database Tables:** `parking_slots`, `parking_assignments`, `visitor_parking_logs`, `parking_violations`

---

### 6.12 Accounting & Finance

**Sub-modules:**

| Sub-Module | Description |
|------------|-------------|
| **Income** | Maintenance fees, interest, facility rental, penalties |
| **Expenses** | Staff salaries, repairs, utilities, vendor payments |
| **Bank & Cash Transactions** | Record all bank/cash inflows & outflows |
| **Financial Reports** | Balance sheet, P&L, collection report, outstanding dues |

```mermaid
flowchart LR
    INCOME[Income - Maintenance, Fees, Penalties] --> LEDGER[(General Ledger)]
    EXPENSES[Expenses - Staff, Repairs, Utilities] --> LEDGER
    BANK[Bank and Cash Transactions] --> LEDGER
    LEDGER --> REPORTS["Financial Reports - Balance Sheet | P&L Statement | Collection Report | Outstanding Dues"]
```

**Database Tables:** `accounts`, `transactions`, `journal_entries`, `income_categories`, `expense_categories`, `bank_accounts`

---

### 6.13 Vendor Management

```mermaid
flowchart TD
    ADD_VENDOR[Add / Manage Vendors - Name, Category, Contact, GST] --> CONTRACT[Define Contracts and AMC - Annual Maintenance Contracts]
    CONTRACT --> WORK_ORDER[Create Work Orders for Vendor]
    WORK_ORDER --> WORK_DONE[Vendor Completes Work]
    WORK_DONE --> PAYMENT_TRACK[Record Payment - Invoice, Due Date, Status]
    PAYMENT_TRACK --> DUE_ALERT[Alert for Due Payments]
```

**Database Tables:** `vendors`, `vendor_contracts`, `work_orders`, `vendor_invoices`, `vendor_payments`

---

### 6.14 Document Management

**Flow:**

```mermaid
flowchart TD
    UPLOAD[Upload Document - Admin / Authorized Role] --> CATEGORIZE[Categorize - By Laws, Agreements, Insurance, Invoices]
    CATEGORIZE --> ACCESS[Set Access Control - All / Role-based / Specific Residents]
    ACCESS --> STORED[Stored in File System - Local / S3 Cloud]
    STORED --> DOWNLOAD[Residents / Users Download]
    STORED --> SHARE[Share via Email / App]
```

**Document Categories:** By-Laws, Maintenance Agreements, Insurance Policies, AMC Contracts, Meeting Minutes, Financial Reports, Circulars

**Database Tables:** `documents`, `document_categories`, `document_access`, `document_downloads`

---

### 6.15 Reports & Dashboards

**Available Reports:**

| Report | Who Can Access | Export Formats |
|--------|---------------|----------------|
| Collection Report | Admin, Accountant | Excel, PDF, CSV |
| Outstanding Dues | Admin, Accountant | Excel, PDF, CSV |
| Complaint Report | Admin, Manager | Excel, PDF, CSV |
| Visitor Report | Admin, Security | Excel, PDF, CSV |
| Staff Attendance Report | Admin, Manager | Excel, PDF, CSV |
| Facility Usage Report | Admin, Manager | Excel, PDF, CSV |
| Parking Report | Admin | Excel, PDF, CSV |
| Financial Report | Admin, Accountant | Excel, PDF, CSV |

**Tech:** Reports use **yajra/laravel-datatables-oracle** for server-side rendering and Laravel's export capabilities (Excel/PDF via spatie/laravel-pdf or maatwebsite/excel to be added).

---

### 6.16 Notifications

**Delivery Channels:**

| Channel | Use Case |
|---------|----------|
| **Push Notification** | Real-time alerts (visitor check-in, payment due, complaint update) |
| **Email** | Bills, receipts, notices, formal communications |
| **SMS** | OTP, visitor pass, payment reminders |
| **WhatsApp (Optional)** | Informal community updates, visitor pre-approval links |

**Implementation:** Laravel's `Notification` facade with multiple channels. Jobs are queued via `queue:listen` for async delivery.

```php
// Pattern to follow for all notifications
Notification::send($user, new VisitorCheckedInNotification($visitor));

// OR per-channel
$user->notify(new MaintenanceBillDueNotification($bill));
```

---

### 6.17 Third-Party Integrations

| Integration | Purpose | Notes |
|-------------|---------|-------|
| **Razorpay / Stripe** | Online payment gateway | Webhooks for payment confirmation |
| **SMS Gateway** | OTP, visitor pass, reminders | Twilio / MSG91 / AWS SNS |
| **Email Service** | Transactional emails | SMTP / Mailgun / AWS SES |
| **Biometric / RFID / QR** | Staff attendance, visitor check-in | Hardware SDK / API |
| **Cloud Storage** | Document & backup storage | AWS S3 / Cloudflare R2 |
| **FCM / APNs** | Mobile push notifications | Firebase Cloud Messaging |
| **WhatsApp Business API** | Community messaging | Meta Business API |

---

### 6.18 User Experience (All Users)

| UX Principle | Implementation |
|-------------|----------------|
| **Easy to Use Interface** | Clean dashboard layout, minimal steps per action |
| **Secure & Role-Based Access** | Laravel Auth + Role middleware on all routes |
| **Real-time Updates** | Notifications, live dashboards (polling or WebSockets) |
| **Mobile Friendly** | TailwindCSS responsive design + planned PWA/native app |
| **Transparency & Better Communication** | Notice board, payment history, complaint tracking |
| **Better Management & Automation** | Auto-billing generation, auto-assignment of complaints |
| **Happier Community** | Polls, voting, event announcements |

---

## 7. End-to-End Process Flows (Mermaid)

### 7.1 Complete Onboarding Flow

```mermaid
flowchart TD
    SA_ACTION[Super Admin Creates Society] --> SA_CREATES_ADMIN[Creates Society Admin Account]
    SA_CREATES_ADMIN --> SOA_SETUP[Society Admin Logs In]
    SOA_SETUP --> PROFILE[Sets Up Society Profile]
    PROFILE --> TOWER[Creates Towers/Blocks]
    TOWER --> FLOORS[Adds Floors]
    FLOORS --> FLATS[Configures Flats/Units]
    FLATS --> CHARGES[Sets Maintenance Charges]
    CHARGES --> STAFF_ADD[Adds Staff - Security, Maintenance]
    STAFF_ADD --> PARKING[Sets Up Parking Slots]
    PARKING --> ROLES[Creates Roles - Manager, Accountant, etc.]
    ROLES --> RESIDENTS[Invites/Registers Residents]
    RESIDENTS --> OPERATIONAL[Society is Operational]
```

### 7.2 Monthly Billing Cycle

```mermaid
flowchart TD
    START([1st of Month]) --> GEN[Auto-generate Bills for all Active Flats]
    GEN --> CHECK{Maintenance Charges Configured?}
    CHECK -- No --> ALERT[Alert Admin: Configure Charges]
    CHECK -- Yes --> BILL_CREATED[Create Bill Record per Flat with all heads]
    BILL_CREATED --> SEND[Send Bill via Email + App + SMS]
    SEND --> DUE_DATE[Due Date: 10th of Month - Configurable]
    DUE_DATE --> PAID{Payment Received?}
    PAID -- Online --> PG_FLOW[Razorpay/Stripe Webhook - Mark Paid]
    PAID -- Cash --> MANUAL[Accountant Records Manual Payment]
    PAID -- Not Paid --> REMINDER_1[Send Reminder on Due Date]
    REMINDER_1 --> OVERDUE{Still Unpaid after 5 days?}
    OVERDUE -- Yes --> LATE_FEE[Apply Late Fee Per configured rule]
    OVERDUE -- No --> FINAL_RECEIPT[Generate and Send Receipt]
    LATE_FEE --> REMINDER_2[Send Final Reminder]
    PG_FLOW --> FINAL_RECEIPT
    MANUAL --> FINAL_RECEIPT
    FINAL_RECEIPT --> LEDGER[Update Accounting Ledger]
```

---

## 8. Sequence Diagrams

### 8.1 Visitor Check-In via QR Code

```mermaid
sequenceDiagram
    actor Resident
    actor Visitor
    actor SecurityGuard
    participant ASMS
    participant NotifService
    participant SMSGateway

    Resident->>ASMS: Pre-approve visitor (name, phone, date)
    ASMS->>ASMS: Generate unique QR/OTP pass
    ASMS->>SMSGateway: Send QR + OTP to Visitor phone
    SMSGateway->>Visitor: SMS with QR link
    Note over Visitor: Visitor arrives at gate
    Visitor->>SecurityGuard: Show QR code on phone
    SecurityGuard->>ASMS: Scan QR code
    ASMS->>ASMS: Validate: active pass, not expired, correct flat
    alt Valid Pass
        ASMS->>SecurityGuard: GRANT ACCESS - Flat B-204, Mr. Sharma
        ASMS->>ASMS: Create check-in record (timestamp, gate)
        ASMS->>NotifService: Queue - Notify Resident of check-in
        NotifService->>Resident: Push Notification: Your visitor has arrived
    else Invalid or Expired
        ASMS->>SecurityGuard: DENIED - Pass expired or invalid
        SecurityGuard->>Resident: Manual call for confirmation
    end
    Note over Visitor: After visit is complete
    SecurityGuard->>ASMS: Record check-out
    ASMS->>ASMS: Calculate visit duration, update log
    ASMS->>NotifService: Queue - Notify Resident of check-out
    NotifService->>Resident: Push: Visitor has left the premises
```

### 8.2 Online Maintenance Payment

```mermaid
sequenceDiagram
    actor Resident
    participant ASMS
    participant PayGateway as Razorpay/Stripe
    participant Webhook
    participant Notif

    ASMS->>Resident: Monthly bill generated and sent
    Resident->>ASMS: Open My Payments - Click Pay Now
    ASMS->>ASMS: Create payment order with gateway
    ASMS->>PayGateway: Create Order (amount, currency, receipt_id)
    PayGateway-->>ASMS: Order ID returned
    ASMS->>Resident: Redirect to payment page with Order ID
    Resident->>PayGateway: Complete payment (UPI/Card/Netbanking)
    PayGateway->>Webhook: POST /webhooks/payment-success
    Webhook->>ASMS: Verify signature + process payment
    ASMS->>ASMS: Mark bill as PAID, create receipt
    ASMS->>Notif: Queue receipt email + push notification
    Notif->>Resident: Receipt email + Payment successful push
    ASMS->>ASMS: Update accounting ledger entry
```

### 8.3 Complaint Lifecycle

```mermaid
sequenceDiagram
    actor Resident
    participant ASMS
    participant Staff
    actor Admin

    Resident->>ASMS: Raise complaint (category, description, photo)
    ASMS->>ASMS: Create complaint record - status OPEN
    ASMS->>Admin: Notify admin of new complaint
    ASMS->>ASMS: Auto-assign to available staff by category
    ASMS->>Staff: Push notification: New complaint assigned
    Staff->>ASMS: Acknowledge complaint - status IN_PROGRESS
    ASMS->>Resident: Your complaint is being worked on
    loop Work in Progress
        Staff->>ASMS: Add progress update or comment
        ASMS->>Resident: Status update notification
    end
    Staff->>ASMS: Mark as RESOLVED with notes
    ASMS->>Resident: Complaint resolved - please rate
    alt Resident Satisfied
        Resident->>ASMS: Rate resolution 1-5 stars + comment
        ASMS->>ASMS: Close complaint, store rating
    else Resident Disputes
        Resident->>ASMS: Reopen complaint with reason
        ASMS->>Admin: Escalation alert
        ASMS->>ASMS: Status back to OPEN and reassigned
    end
```

---

## 9. Database Schema Design

> **Note:** Current migrations only include `users`, `password_reset_tokens`, `sessions`, `cache`, and `jobs` tables. The following schema represents the **planned full schema** to be implemented per the workflow.

### 9.1 Core Tables

| Table | Key Columns | Description |
|-------|-------------|-------------|
| `societies` | id, name, registration_no, address, city, state, pincode, logo, contact_email, contact_phone, is_active | Tenant unit — each society is a tenant |
| `users` | id, society_id (FK), name, email, password, phone, profile_photo, role (enum), is_active, email_verified_at, last_login_at | All user types in one table |
| `towers` | id, society_id (FK), name, code, total_floors | Physical building blocks/wings |
| `floors` | id, tower_id (FK), floor_number, label, flat_count | Floors within towers |
| `flats` | id, floor_id (FK), society_id (FK), flat_number, type (enum), status (enum), owner_id (FK), tenant_id (FK), area_sqft | Individual residential units |

**Flat Type Enum:** `1RK`, `1BHK`, `2BHK`, `3BHK`, `4BHK`, `Penthouse`, `Commercial`

**Flat Status Enum:** `vacant`, `owner_occupied`, `tenant_occupied`

**User Role Enum:** `super_admin`, `society_admin`, `manager`, `accountant`, `security_guard`, `maintenance_staff`, `resident`, `visitor`

### 9.2 Visitor & Staff Tables

| Table | Key Columns | Description |
|-------|-------------|-------------|
| `visitors` | id, society_id (FK), flat_id (FK), pre_approved_by (FK), name, phone, purpose, pass_type, qr_code, otp, valid_from, valid_until, is_active | Visitor records with pass details |
| `visitor_logs` | id, visitor_id (FK), checked_in_by (FK), checked_out_by (FK), checked_in_at, checked_out_at, gate_number, vehicle_number, notes | Entry/exit log |
| `staff` | id, society_id (FK), user_id (FK), biometric_id, department, shift, joining_date, salary | Staff profiles |
| `attendance_logs` | id, staff_id (FK), attendance_date, check_in_time, check_out_time, method (enum), hours_worked, status (enum) | Daily attendance records |

**Attendance Method Enum:** `biometric`, `mobile`, `manual`

**Attendance Status Enum:** `present`, `absent`, `late`, `half_day`, `holiday`

### 9.3 Billing & Payment Tables

| Table | Key Columns | Description |
|-------|-------------|-------------|
| `maintenance_heads` | id, society_id (FK), name, description, amount, billing_type (enum), frequency (enum), is_active | Charge categories |
| `maintenance_bills` | id, society_id (FK), flat_id (FK), bill_number, bill_date, due_date, total_amount, paid_amount, late_fee, status (enum) | Monthly invoices |
| `bill_items` | id, bill_id (FK), maintenance_head_id (FK), description, amount | Line items per bill |
| `payments` | id, bill_id (FK), paid_by (FK), payment_gateway_id, payment_method, amount, status (enum), paid_at, receipt_number, gateway_response (JSON) | Payment transactions |

**Bill Status Enum:** `pending`, `partial`, `paid`, `overdue`

**Payment Status Enum:** `pending`, `success`, `failed`, `refunded`

### 9.4 Complaints & Facilities Tables

| Table | Key Columns | Description |
|-------|-------------|-------------|
| `complaints` | id, society_id (FK), flat_id (FK), raised_by (FK), assigned_to (FK), category_id (FK), title, description, photo_path, priority (enum), status (enum), sla_deadline, rating, rating_comment | Complaint records |
| `complaint_categories` | id, society_id (FK), name, sla_hours, default_staff_role | Categories with SLA rules |
| `facilities` | id, society_id (FK), name, description, capacity, hourly_rate, deposit_amount, requires_approval, is_active | Shared amenities |
| `facility_time_slots` | id, facility_id (FK), day_of_week, start_time, end_time, is_blocked | Available time slots |
| `bookings` | id, facility_id (FK), resident_id (FK), booking_date, start_time, end_time, status (enum), deposit_paid, notes | Facility booking records |

**Complaint Priority Enum:** `low`, `medium`, `high`, `critical`

**Complaint Status Enum:** `open`, `assigned`, `in_progress`, `resolved`, `closed`, `escalated`

**Booking Status Enum:** `pending`, `approved`, `rejected`, `cancelled`, `completed`

### 9.5 Other Key Tables

| Table | Key Columns |
|-------|-------------|
| `parking_slots` | id, society_id, slot_number, type, level, assigned_flat_id, is_visitor_slot |
| `parking_assignments` | id, parking_slot_id, flat_id, vehicle_number, vehicle_type, assigned_date |
| `visitor_parking_logs` | id, parking_slot_id, visitor_id, checked_in_at, checked_out_at, vehicle_number |
| `notices` | id, society_id, created_by, title, body, category, target_type, scheduled_at, published_at |
| `notice_recipients` | id, notice_id, user_id, read_at |
| `polls` | id, notice_id, question, ends_at |
| `poll_options` | id, poll_id, option_text |
| `poll_votes` | id, poll_id, poll_option_id, user_id |
| `vendors` | id, society_id, name, category, contact_person, phone, email, gst_number, is_active |
| `vendor_contracts` | id, vendor_id, title, start_date, end_date, amount, type |
| `work_orders` | id, vendor_id, society_id, title, description, assigned_date, completion_date, status, amount |
| `documents` | id, society_id, uploaded_by, title, category, file_path, access_level, file_size, mime_type |
| `notifications` | id, notifiable_type, notifiable_id, type, data, read_at | Standard Laravel notifications table |

---

## 10. Request Lifecycle

```mermaid
sequenceDiagram
    participant Client as Browser / Mobile
    participant Nginx as Web Server Nginx
    participant Laravel as Laravel Application
    participant Middleware as Middleware Stack
    participant Router as Router web.php
    participant Controller as Controller
    participant Service as Service Layer
    participant Model as Eloquent Model
    participant DB as Database
    participant Cache as Cache Redis

    Client->>Nginx: HTTP Request
    Nginx->>Laravel: Forward to public/index.php
    Laravel->>Middleware: Run global middleware chain
    Note over Middleware: VerifyCsrfToken, StartSession, Auth checks
    Middleware->>Router: Match route to handler
    Router->>Middleware: Route-specific middleware (auth, role, throttle)
    Middleware->>Controller: Invoke controller method
    Controller->>Controller: Validate request (Form Request / inline)
    Controller->>Service: Call service method with validated data
    Service->>Cache: Check cache first
    alt Cache Hit
        Cache-->>Service: Return cached data
    else Cache Miss
        Service->>Model: Eloquent query
        Model->>DB: SQL query
        DB-->>Model: Result set
        Model-->>Service: Eloquent collection/model
        Service->>Cache: Store result in cache
    end
    Service-->>Controller: Processed result
    Controller-->>Client: Blade view / JSON response
```

### Bootstrap Sequence (`bootstrap/app.php`)

```php
Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',       // Web routes
        commands: __DIR__.'/../routes/console.php',  // Console commands
        health: '/up',                              // Health check endpoint
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register global & route middleware here
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'), // API -> JSON errors
        );
    })
    ->create();
```

---

## 11. API Interactions & Integration Points

### 11.1 Payment Gateway (Razorpay / Stripe)

```
POST /billing/{bill}/pay           → Create payment order
POST /webhooks/razorpay            → Handle Razorpay webhook (verify HMAC signature)
POST /webhooks/stripe              → Handle Stripe webhook (verify Stripe signature)
GET  /billing/{bill}/receipt       → Download receipt PDF
```

**Security:** Webhook payloads must be signature-verified before processing.

### 11.2 Notification Dispatch Queue

All notifications are dispatched as **queued jobs** to avoid blocking HTTP responses:

```
Queue: notifications
Jobs: SendPushNotification, SendSMSNotification, SendEmailNotification, SendWhatsAppMessage
```

### 11.3 Biometric / QR Integration

```
POST /api/biometric/check-in       → Staff biometric check-in (device pushes to API)
POST /api/visitor/scan-qr          → Security scans visitor QR
GET  /api/visitor/pass/{token}     → Validate visitor pass
```

### 11.4 Report Exports

```
GET /reports/{type}/export?format=excel
GET /reports/{type}/export?format=pdf
GET /reports/{type}/export?format=csv
```

---

## 12. Error Handling Strategy

### HTTP Error Responses

| Status Code | Scenario | Response |
|------------|----------|----------|
| `200` | Success | Data / View |
| `201` | Created | New resource |
| `302` | Redirect | Login, Dashboard |
| `400` | Bad Request | Validation errors |
| `401` | Unauthenticated | Redirect to login |
| `403` | Unauthorized | Access denied view / JSON |
| `404` | Not Found | Custom 404 page |
| `422` | Validation Failed | Field errors JSON |
| `429` | Too Many Requests | Rate limit hit |
| `500` | Server Error | Generic error page (debug=false) |

### API Error Format (JSON)

```json
{
  "status": "error",
  "message": "Validation failed",
  "errors": {
    "field_name": ["Error message"]
  },
  "code": 422
}
```

### Key Middleware for Error Handling

- `ThrottleRequests` — Rate limiting on auth & API routes
- `HandleCors` — CORS headers for API endpoints
- Custom `HandleApiErrors` — JSON error formatting for `api/*` routes
- `\Illuminate\Foundation\Configuration\Exceptions` — configured in `bootstrap/app.php`

---

## 13. Validation Rules Reference

### User Registration / Profile

```php
'name'     => 'required|string|max:255',
'email'    => 'required|email|unique:users,email',
'phone'    => 'required|string|digits:10',
'password' => 'required|min:8|confirmed',
'role'     => 'required|in:manager,accountant,security_guard,maintenance_staff,resident',
```

### Flat Creation

```php
'floor_id'    => 'required|exists:floors,id',
'flat_number' => 'required|string|unique:flats,flat_number,NULL,id,society_id,'.$societyId,
'type'        => 'required|in:1RK,1BHK,2BHK,3BHK,4BHK,Penthouse',
'area_sqft'   => 'nullable|numeric|min:100',
```

### Visitor Pre-Approval

```php
'name'        => 'required|string|max:100',
'phone'       => 'required|digits:10',
'purpose'     => 'required|string|max:255',
'pass_type'   => 'required|in:single,recurring',
'valid_from'  => 'required|date|after_or_equal:today',
'valid_until' => 'required|date|after:valid_from',
```

### Maintenance Bill Payment

```php
'bill_id'        => 'required|exists:maintenance_bills,id',
'payment_method' => 'required|in:online,cash,cheque,bank_transfer',
'amount'         => 'required|numeric|min:1',
```

### Complaint

```php
'category_id' => 'required|exists:complaint_categories,id',
'title'       => 'required|string|max:200',
'description' => 'required|string|min:10',
'photo'       => 'nullable|image|mimes:jpg,png,webp|max:5120', // 5MB
'priority'    => 'nullable|in:low,medium,high',
```

---

## 14. Folder Structure

The planned production folder structure for ASMS:

```
ASMS/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       ├── GenerateMonthlyBills.php
│   │       ├── SendPaymentReminders.php
│   │       └── ProcessAttendanceReports.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php          # Base controller
│   │   │   ├── Auth/                   # Auth controllers
│   │   │   ├── SuperAdmin/             # Super admin controllers
│   │   │   ├── Admin/                  # Society admin controllers
│   │   │   ├── Resident/               # Resident portal controllers
│   │   │   ├── Billing/                # Billing module controllers
│   │   │   ├── Complaint/              # Complaint module controllers
│   │   │   ├── Visitor/                # Visitor management controllers
│   │   │   ├── Facility/               # Facility booking controllers
│   │   │   ├── Notice/                 # Notice board controllers
│   │   │   ├── Parking/                # Parking controllers
│   │   │   ├── Staff/                  # Staff & attendance controllers
│   │   │   ├── Accounting/             # Finance controllers
│   │   │   ├── Vendor/                 # Vendor management controllers
│   │   │   ├── Document/               # Document controllers
│   │   │   ├── Report/                 # Reports controllers
│   │   │   └── Webhook/                # Payment webhook controllers
│   │   ├── Middleware/
│   │   │   ├── CheckRole.php           # RBAC middleware
│   │   │   ├── CheckSociety.php        # Tenant scoping middleware
│   │   │   ├── RedirectIfNoSociety.php
│   │   │   └── ApiAuthentication.php
│   │   └── Requests/                   # Form Request classes (per module)
│   │       ├── Visitor/
│   │       ├── Billing/
│   │       ├── Complaint/
│   │       └── ...
│   ├── Jobs/                           # Queued jobs
│   │   ├── SendMaintenanceBill.php
│   │   ├── SendNotification.php
│   │   ├── ProcessPaymentWebhook.php
│   │   └── GenerateReport.php
│   ├── Models/
│   │   ├── User.php                    # (exists)
│   │   ├── Society.php
│   │   ├── Tower.php
│   │   ├── Floor.php
│   │   ├── Flat.php
│   │   ├── Visitor.php
│   │   ├── VisitorLog.php
│   │   ├── Staff.php
│   │   ├── AttendanceLog.php
│   │   ├── MaintenanceHead.php
│   │   ├── MaintenanceBill.php
│   │   ├── Payment.php
│   │   ├── Complaint.php
│   │   ├── ComplaintCategory.php
│   │   ├── Facility.php
│   │   ├── Booking.php
│   │   ├── Notice.php
│   │   ├── Poll.php
│   │   ├── ParkingSlot.php
│   │   ├── Vendor.php
│   │   └── Document.php
│   ├── Notifications/
│   │   ├── VisitorCheckedIn.php
│   │   ├── MaintenanceBillDue.php
│   │   ├── ComplaintUpdated.php
│   │   ├── BookingConfirmed.php
│   │   └── NewNotice.php
│   ├── Policies/
│   │   ├── ComplaintPolicy.php
│   │   ├── FlatPolicy.php
│   │   └── BookingPolicy.php
│   ├── Providers/
│   │   └── AppServiceProvider.php      # (exists)
│   └── Services/                       # Business logic services
│       ├── BillingService.php
│       ├── VisitorService.php
│       ├── NotificationService.php
│       ├── ReportService.php
│       └── PaymentGatewayService.php
├── bootstrap/
│   └── app.php                         # (exists)
├── config/
│   ├── app.php                         # (exists)
│   ├── auth.php                        # (exists)
│   ├── cache.php                       # (exists)
│   ├── database.php                    # (exists)
│   ├── datatables.php                  # (exists) Yajra DataTables
│   ├── filesystems.php                 # (exists)
│   ├── logging.php                     # (exists)
│   ├── mail.php                        # (exists)
│   ├── queue.php                       # (exists)
│   ├── services.php                    # (exists) Third-party API keys
│   └── session.php                     # (exists)
├── database/
│   ├── factories/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php   # (exists)
│   │   ├── 0001_01_01_000001_create_cache_table.php   # (exists)
│   │   ├── 0001_01_01_000002_create_jobs_table.php    # (exists)
│   │   ├── xxxx_create_societies_table.php            # (planned)
│   │   ├── xxxx_create_towers_table.php               # (planned)
│   │   ├── xxxx_create_floors_table.php               # (planned)
│   │   ├── xxxx_create_flats_table.php                # (planned)
│   │   └── ...all other planned migrations
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── SuperAdminSeeder.php
│       ├── RoleSeeder.php
│       └── SampleSocietySeeder.php
├── public/
│   ├── index.php                       # Entry point (exists)
│   └── build/                          # Vite compiled assets
├── resources/
│   ├── css/
│   │   └── app.css                     # TailwindCSS entry (exists)
│   ├── js/
│   │   └── app.js                      # JavaScript entry
│   └── views/
│       ├── welcome.blade.php           # (exists - to be replaced)
│       ├── layouts/                    # Master layouts
│       ├── auth/                       # Login, register, forgot password
│       ├── super-admin/
│       ├── admin/
│       ├── resident/
│       ├── billing/
│       ├── complaints/
│       ├── visitors/
│       ├── facilities/
│       ├── notices/
│       ├── parking/
│       ├── staff/
│       ├── accounting/
│       ├── vendors/
│       ├── documents/
│       ├── reports/
│       └── components/                 # Reusable Blade components
├── routes/
│   ├── web.php                         # (exists - to be expanded)
│   └── console.php                     # (exists)
├── storage/
├── tests/
│   ├── Feature/
│   └── Unit/
├── composer.json                       # (exists)
├── package.json                        # (exists)
├── vite.config.js                      # (exists)
└── ASMS_FLOW.md                        # This document
```

---

## 15. Naming Conventions

### PHP / Laravel

| Entity | Convention | Example |
|--------|-----------|---------|
| Classes | `PascalCase` | `MaintenanceBillController` |
| Methods | `camelCase` | `generateMonthlyBills()` |
| Variables | `camelCase` | `$maintenanceBill` |
| Constants | `UPPER_SNAKE_CASE` | `MAX_BOOKING_SLOTS` |
| Database Tables | `snake_case` plural | `maintenance_bills` |
| Database Columns | `snake_case` | `flat_number`, `due_date` |
| Migrations | Timestamp + description | `2024_01_15_100000_create_flats_table.php` |
| Route Names | `dot.notation` | `admin.billing.index` |
| Blade Views | `kebab-case` | `maintenance-bill.blade.php` |
| Blade Components | `kebab-case` | `<x-alert-badge>` |
| Models | `PascalCase` singular | `MaintenanceBill.php` |
| Controllers | `PascalCase` + Controller | `MaintenanceBillController.php` |
| Form Requests | `PascalCase` + Request | `StoreComplaintRequest.php` |
| Jobs | `PascalCase` verb+noun | `SendMaintenanceBillJob.php` |
| Notifications | `PascalCase` descriptive | `VisitorCheckedInNotification.php` |

### JavaScript / CSS

| Entity | Convention | Example |
|--------|-----------|---------|
| JS Functions | `camelCase` | `initDataTable()` |
| CSS Variables | `--kebab-case` | `--primary-color` |
| Tailwind Classes | Standard utility | `bg-blue-600 hover:bg-blue-700` |

---

## 16. Coding Patterns & Best Practices

### 16.1 Controller Pattern

```php
// All controllers extend base Controller
// Use dependency injection in constructor for services
// Use Form Request classes for validation
// Return consistent response formats

class MaintenanceBillController extends Controller
{
    public function __construct(
        private readonly BillingService $billingService
    ) {}

    public function index(Request $request): View
    {
        $bills = MaintenanceBill::query()
            ->where('society_id', auth()->user()->society_id)
            ->with(['flat', 'flat.floor', 'flat.floor.tower'])
            ->latest()
            ->paginate(20);

        return view('billing.index', compact('bills'));
    }

    public function store(StoreMaintenanceBillRequest $request): RedirectResponse
    {
        $this->billingService->generateBill($request->validated());
        return redirect()->route('admin.billing.index')
            ->with('success', 'Bill generated successfully.');
    }
}
```

### 16.2 Model Pattern

```php
// Use $fillable or Attribute-based fillable (PHP 8 attributes)
// Define relationships explicitly
// Use Eloquent scopes for common queries
// Cast JSON and date fields properly

class MaintenanceBill extends Model
{
    use HasFactory;

    #[Fillable(['society_id', 'flat_id', 'bill_number', 'bill_date', 'due_date', 'total_amount', 'status'])]

    protected function casts(): array
    {
        return [
            'bill_date'    => 'date',
            'due_date'     => 'date',
            'total_amount' => 'decimal:2',
            'paid_amount'  => 'decimal:2',
        ];
    }

    // Relationships
    public function flat(): BelongsTo    { return $this->belongsTo(Flat::class); }
    public function payments(): HasMany  { return $this->hasMany(Payment::class, 'bill_id'); }
    public function society(): BelongsTo { return $this->belongsTo(Society::class); }

    // Scopes
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', 'pending')->where('due_date', '<', today());
    }

    public function scopeForSociety(Builder $query, int $societyId): Builder
    {
        return $query->where('society_id', $societyId);
    }
}
```

### 16.3 Service Layer Pattern

```php
// Business logic lives in Services, NOT in Controllers
// Services are injected via constructor DI
// Services should be single-responsibility

class BillingService
{
    public function generateMonthlyBills(Society $society): void
    {
        $activeFlats = Flat::where('society_id', $society->id)
            ->where('status', '!=', 'vacant')
            ->get();

        foreach ($activeFlats as $flat) {
            DB::transaction(function () use ($flat, $society) {
                $bill = $this->createBill($flat, $society);
                $this->attachBillItems($bill, $society);
                dispatch(new SendMaintenanceBillJob($bill));
            });
        }
    }
}
```

### 16.4 DataTables Pattern (yajra)

```php
// Use in controller for server-side DataTables
public function datatable(Request $request): JsonResponse
{
    $query = Complaint::query()
        ->where('society_id', auth()->user()->society_id)
        ->with(['category', 'raisedBy', 'assignedTo']);

    return DataTables::of($query)
        ->addColumn('action', fn($row) => view('complaints.partials.actions', compact('row'))->render())
        ->rawColumns(['action'])
        ->make(true);
}
```

### 16.5 Route Organization

```php
// routes/web.php — Grouped with prefix and middleware

// Super Admin Routes
Route::prefix('super-admin')
    ->middleware(['auth', 'role:super_admin'])
    ->name('super-admin.')
    ->group(function () {
        Route::resource('societies', SuperAdmin\SocietyController::class);
        Route::resource('admins', SuperAdmin\AdminController::class);
    });

// Society Admin Routes
Route::prefix('admin')
    ->middleware(['auth', 'role:society_admin|manager', 'check.society'])
    ->name('admin.')
    ->group(function () {
        Route::resource('users', Admin\UserController::class);
        Route::resource('billing', BillingController::class);
    });

// Resident Routes
Route::prefix('resident')
    ->middleware(['auth', 'role:resident'])
    ->name('resident.')
    ->group(function () {
        Route::get('dashboard', [ResidentController::class, 'dashboard'])->name('dashboard');
        Route::resource('complaints', Resident\ComplaintController::class)->only(['index', 'create', 'store']);
        Route::resource('visitors', Resident\VisitorController::class);
        Route::resource('bookings', Resident\BookingController::class);
        Route::get('payments', [Resident\PaymentController::class, 'index'])->name('payments.index');
    });
```

---

## 17. Edge Cases & Business Rules

| # | Scenario | Rule / Handling |
|---|---------|----------------|
| 1 | Flat has no resident | Bills should not be generated; skip vacant flats |
| 2 | Resident transfers flat mid-month | Prorate billing for partial month (configurable) |
| 3 | Same resident owns multiple flats | Separate bill per flat; consolidated view in portal |
| 4 | Payment gateway timeout | Mark payment as PENDING; reconcile via webhook replay |
| 5 | Duplicate payment attempt | Idempotency key on payment orders; reject duplicates |
| 6 | Visitor pass expires during active visit | Do not invalidate active check-in; log expiry note |
| 7 | Staff biometric fails | Fall back to manual entry with supervisor approval flag |
| 8 | Complaint auto-assigned to unavailable staff | Re-assign to backup staff or queue to admin |
| 9 | Facility booking conflict | Pessimistic lock on slot during booking transaction |
| 10 | Notice to all residents (large society) | Queue bulk notification as background job; chunked dispatch |
| 11 | Document access for ex-residents | Revoke access upon flat status change to vacant |
| 12 | SLA breach on complaint | Trigger escalation notification to admin immediately |
| 13 | Negative balance in accounting | Flag and alert admin; do not allow negative balance auto-adjustment |
| 14 | Multiple admins for one society | All society admins see same data; audit log per admin action |
| 15 | Super Admin accessing tenant data | Audit logged; read-only unless explicitly elevated |

---

## 18. Assumptions & Known Gaps

> Items marked with NEEDS CLARIFICATION require product owner input before implementation.

### Assumptions Made

| # | Assumption |
|---|-----------|
| A1 | Each society is a self-contained tenant; data isolated via `society_id` |
| A2 | The `users` table holds all roles with a `role` enum column |
| A3 | Mobile app will use the same Laravel backend via a separate `api/*` route group |
| A4 | Razorpay is the default payment gateway; Stripe is a configurable alternative |
| A5 | WhatsApp integration is optional and gated behind a feature flag |
| A6 | Biometric device pushes check-in data via REST API to the ASMS backend |
| A7 | All monetary values are stored in Indian Rupees (INR) as decimals |
| A8 | The `datatables.php` config (already present) indicates server-side DataTables for all list views |

### Known Gaps (To Be Resolved)

| # | Gap | Priority |
|---|-----|---------|
| G1 | Role management: enum in `users` table vs separate `roles` table (Spatie Laravel Permission) | High |
| G2 | Multi-admin per society: needs explicit design for concurrent admin actions | High |
| G3 | Mobile app strategy: PWA (Blade+JS) vs native iOS/Android vs Flutter | High |
| G4 | Subscription plan structure: what features are gated per plan? | Medium |
| G5 | AGM / Meeting module: not mentioned in diagram but implied by document category | Medium |
| G6 | Intercom / gate communication: integration with physical gate systems | Low |
| G7 | Export library not installed: need `maatwebsite/excel` or `barryvdh/laravel-dompdf` for PDF/Excel | Medium |
| G8 | Full-text search across complaints, notices, documents: consider Laravel Scout + Meilisearch | Low |

---

## 19. Glossary

| Term | Definition |
|------|-----------|
| **ASMS** | Apartment / Society Management System — this application |
| **Society** | The tenant unit; a housing complex or apartment building |
| **Tower / Block / Wing** | A named vertical building within a society |
| **Flat / Unit** | An individual residential or commercial unit |
| **Resident** | An Owner or Tenant occupying a flat |
| **Super Admin** | Platform-level administrator managing all societies |
| **Society Admin** | Admin for a single society; configured by Super Admin |
| **Maintenance Head** | A billing charge category (e.g., "Water Charges", "Sinking Fund") |
| **Maintenance Bill** | The monthly invoice sent to a flat combining all maintenance heads |
| **Visitor Pass** | A QR/OTP code pre-approved by a resident for a specific visitor |
| **AMC** | Annual Maintenance Contract with a vendor |
| **Work Order** | A formal request issued to a vendor for specific work |
| **SLA** | Service Level Agreement — the time limit to resolve a complaint |
| **DataTables** | Server-side pagination/search library (yajra/laravel-datatables-oracle) |
| **Gate** | Physical entry/exit point of the society; managed by Security Guards |
| **Facility** | A shared amenity (clubhouse, gym, swimming pool, badminton court) |
| **Ledger** | The accounting record of all financial transactions |
| **OTP** | One-Time Password — used for visitor authentication at gate |
| **RBAC** | Role-Based Access Control — permission model used throughout ASMS |
| **Tenant** | In multi-tenancy: a "Society" is a tenant. In residential context: a person renting a flat. Context-dependent. |
| **Vite** | Frontend build tool used for CSS/JS bundling |
| **Blade** | Laravel's template engine for server-rendered HTML views |
| **Pail** | Laravel tool for real-time log tailing during development |
| **Yajra DataTables** | Laravel package for server-side DataTables (sorting, filtering, pagination) |

---

## 20. Developer Notes & Onboarding Guide

### 20.1 Getting Started

```bash
# 1. Clone the repository
git clone <repository-url> ASMS
cd ASMS

# 2. Install dependencies
composer install
npm install

# 3. Environment setup
cp .env.example .env
php artisan key:generate

# 4. Database setup (SQLite for local dev — default)
touch database/database.sqlite
php artisan migrate
php artisan db:seed  # Run seeders for sample data

# 5. Storage symlink (for file uploads)
php artisan storage:link

# 6. Start development servers (all at once)
composer run dev
# This concurrently runs:
#   php artisan serve       (port 8000)
#   php artisan queue:listen --tries=1 --timeout=0
#   php artisan pail --timeout=0   (log tailing)
#   npm run dev             (Vite HMR)
```

### 20.2 Environment Variables (Key)

```env
APP_NAME="ASMS - Society Management"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql           # Switch to mysql for production
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asms_db
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io    # Use Mailtrap for dev

QUEUE_CONNECTION=database     # Switch to redis for production

# Payment Gateways
RAZORPAY_KEY=
RAZORPAY_SECRET=
STRIPE_KEY=
STRIPE_SECRET=

# SMS Gateway
SMS_GATEWAY_PROVIDER=        # msg91, twilio, etc.
SMS_API_KEY=

# Push Notifications
FCM_SERVER_KEY=
```

### 20.3 Key Artisan Commands

```bash
# Generate monthly bills (scheduled)
php artisan billing:generate-monthly

# Send payment reminders
php artisan billing:send-reminders

# Process attendance reports
php artisan attendance:generate-report

# Clear all caches
php artisan optimize:clear

# Run tests
composer run test
php artisan test --filter=BillingTest

# Queue management
php artisan queue:work --queue=notifications,default
php artisan queue:failed            # View failed jobs
php artisan queue:retry all         # Retry all failed jobs
```

### 20.4 Development Workflow (per feature)

1. Create Migration → Run `php artisan migrate`
2. Create Model → Define relationships, casts, scopes
3. Create Form Request → Define validation rules
4. Create Service → Implement business logic
5. Create Controller → Inject service, call service methods
6. Add Routes → Group under correct prefix/middleware
7. Create Blade Views → Use layout inheritance
8. Write Feature Tests → Cover happy path + edge cases

### 20.5 Security Checklist

- [ ] All routes behind `auth` middleware
- [ ] RBAC middleware (`CheckRole`) on all sensitive routes
- [ ] Society scoping middleware (`CheckSociety`) on all admin routes
- [ ] CSRF protection active on all POST/PUT/DELETE forms
- [ ] Payment webhooks verified via HMAC signature
- [ ] File uploads validated (type, size, extension)
- [ ] `password` and `remember_token` columns blacklisted in DataTables config (already configured in `config/datatables.php`)
- [ ] XSS: Blade `{{ }}` escapes by default; use `{!! !!}` ONLY for trusted HTML
- [ ] SQL Injection: Use Eloquent or Query Builder parameterized queries ONLY
- [ ] Rate limiting on auth routes and API endpoints

### 20.6 Testing Strategy

```
tests/
├── Feature/
│   ├── Auth/LoginTest.php
│   ├── Billing/BillGenerationTest.php
│   ├── Visitor/VisitorCheckInTest.php
│   ├── Complaint/ComplaintLifecycleTest.php
│   └── ...
└── Unit/
    ├── Services/BillingServiceTest.php
    ├── Models/MaintenanceBillTest.php
    └── ...
```

**Run tests:**
```bash
composer run test
# OR
php artisan test --parallel
```

### 20.7 Production Deployment Checklist

```bash
# Build frontend assets
npm run build

# Optimize for production
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Switch DB to MySQL
# Update .env: DB_CONNECTION=mysql

# Switch Queue to Redis
# Update .env: QUEUE_CONNECTION=redis

# Set APP_DEBUG=false in production
# Set APP_ENV=production
```

---

*Document prepared on: 2026-08-05 | Framework: Laravel 13.x | Project: ASMS v1.0*

*This document should be updated whenever:*
- *A new module is implemented*
- *A schema change is made*
- *A business rule is modified*
- *A new dependency is added*
- *An architectural decision is made*

---

**Key Benefits Summary:**

| Benefit | Impact |
|---------|--------|
| Better Security & Visitor Tracking | Digital visitor passes, QR-based gate entry, full audit trail |
| Timely Maintenance & Issue Resolution | Automated complaint routing, SLA enforcement, escalation alerts |
| Online Payments & Transparency | Razorpay/Stripe integration, digital receipts, payment history |
| Paperless Management | All documents, notices, receipts in digital form |
| Real-time Reports & Insights | Server-side DataTables, exportable reports (Excel/PDF/CSV) |
| Stronger Community Engagement | Polls, voting, notice board, announcements |
| Saves Time, Cost & Effort | Automated billing generation, queue-based notifications |
