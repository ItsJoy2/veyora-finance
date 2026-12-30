# Veyora Finance / Capitronix Platform

## Comprehensive Technical and Business Documentation

**Project Type:** Laravel-based Financial Investment, Wallet, Referral and Admin Management Platform  
**Documentation Language:** Bangla-English Mixed Language  
**Framework:** Laravel 12  
**Documentation Scope:** Repository implementation verified from source code  
**Source Root:** `/home/adi/Work/veyora-finance`

---

## Table of Contents

1. [Chapter 1: Project Overview](#chapter-1-project-overview)
2. [Chapter 2: Project Features & Functionalities](#chapter-2-project-features--functionalities)
3. [Chapter 3: User Roles & Permissions](#chapter-3-user-roles--permissions)
4. [Chapter 4: Complete System Workflow](#chapter-4-complete-system-workflow)
5. [Chapter 5: Bonus Distribution System](#chapter-5-bonus-distribution-system)
6. [Chapter 6: Financial & Wallet Management](#chapter-6-financial--wallet-management)
7. [Chapter 7: Database Architecture](#chapter-7-database-architecture)
8. [Chapter 8: API Documentation](#chapter-8-api-documentation)
9. [Chapter 9: Technical Architecture](#chapter-9-technical-architecture)
10. [Chapter 10: Admin Panel Documentation](#chapter-10-admin-panel-documentation)
11. [Chapter 11: Security & Data Protection](#chapter-11-security--data-protection)
12. [Chapter 12: Notification System](#chapter-12-notification-system)
13. [Chapter 13: Reports & Analytics](#chapter-13-reports--analytics)
14. [Chapter 14: Installation & Deployment Guide](#chapter-14-installation--deployment-guide)
15. [Chapter 15: Limitations & Future Enhancements](#chapter-15-limitations--future-enhancements)
16. [Chapter 16: Complete Project Feature List](#chapter-16-complete-project-feature-list)
17. [Chapter 17: Complete Business Logic Documentation](#chapter-17-complete-business-logic-documentation)
18. [Chapter 18: Project Conclusion](#chapter-18-project-conclusion)

---

# Chapter 1: Project Overview

## 1.1 Project Name

Repository-এর প্রকল্পটি **Veyora Finance** নামে পরিচিত, আবার source, migration seed এবং UI তে **Capitronix/BizNode/Edulife** নামও দেখা যায়। এটি মূলত একটি **investment and referral financial platform**।

## 1.2 Project Introduction

Projectটি Laravel 12 ভিত্তিক একটি web application যেখানে:

- User registration এবং authentication;
- User wallet management;
- Package-based investment;
- Daily ROI/interest distribution;
- Referral এবং generation commission;
- Activation code system;
- Deposit এবং withdrawal;
- Internal transfer;
- KYC verification;
- Admin dashboard এবং management panel

implemented আছে।

## 1.3 Project Background

Codebase থেকে স্পষ্ট যে platformটি MLM-style referral hierarchy, activation code এবং investment package—এই তিনটি কার্যক্রমের ওপর ভিত্তি করে পরিচালিত হয়েছে। Projectটি server-rendered Blade admin interface এবং mobile-friendly/third-party client-এর জন্য JSON API উভয়ই expose করে।

## 1.4 Project Purpose

Platformটির purpose হলো:

- User-এর জন্য investment package purchase ও profit tracking;
- Wallet থেকে package purchase, transfer এবং withdrawal;
- Referral team monitoring;
- Activation code দিয়ে account activation;
- External payment gateway বা blockchain payment interface-এর মাধ্যমে deposit;
- Admin-এর জন্য user, deposit, withdrawal, KYC এবং commission control।

## 1.5 Problem Statement

Traditional investment/referral process-এ ledger tracking, commission calculation, account activation এবং approval workflow manual হয়ে থাকে। এই projectটি:

- Transaction record;
- Wallet balance;
- Referral hierarchy;
- Investment lifecycle;
- Withdrawal and KYC approval

centralized database operations-এর মাধ্যমে manage করার চেষ্টা করে।

## 1.6 Proposed Solution

Laravel MVC architecture-এর মাধ্যমে systemটি Controllers, Services, Eloquent Models এবং Blade Views-এ বিভক্ত। Financial calculations-এর জন্য dedicated `Transactions` ledger এবং `TransactionService` ব্যবহার করা হয়েছে। REST-like JSON API Sanctum token-এর মাধ্যমে authenticate করে।

## 1.7 Project Vision

একটি auditable, configurable এবং scalable financial management platform তৈরি করা, যেখানে investment return, referral commission এবং wallet movement transparent ledger-এর মাধ্যমে track করা যায়।

## 1.8 Project Mission

- Secure account and wallet operations;
- Automated and manual cron-driven profit calculation;
- Hierarchical referral commission;
- Admin-controlled settings এবং approval;
- Transaction history এবং reporting।

## 1.9 Project Objectives

1. User onboarding এবং activation.
2. Multiple wallet balance management.
3. Package purchase এবং ROI lifecycle.
4. Direct referral ও multi-level generation income.
5. Deposit, transfer, withdrawal এবং conversion.
6. KYC এবং account verification.
7. Admin analytics এবং moderation.

## 1.10 Target Users

| User Type | Primary Need |
|---|---|
| Individual Investor/User | Deposit, package purchase, ROI এবং referral income |
| Referral Participant | Direct team ও downline monitoring |
| Administrator | User moderation, approvals, settings, reports |

## 1.11 Project Scope

Project scope-এর মধ্যে account management, API, financial wallet, package investment, KYC, referral, admin dashboard এবং external payment webhook অন্তর্ভুক্ত। SMS, push notification এবং formal payment-method UI সম্পূর্ণভাবে verified হয়নি।

## 1.12 Project Benefits

- Centralized wallet and ledger;
- Automated daily investment profit;
- Hierarchy-based earnings;
- Admin-configurable withdrawal/transfer/level commission;
- Caching এবং paginated records;
- KYC document review.

# Chapter 2: Project Features & Functionalities

| Feature | Description | Status | Main Source |
|---|---|---|---|
| User Registration/Login | Email/password registration and Sanctum login | Implemented | `AuthServices.php`, `AuthController.php` |
| Password Reset | Six-digit email code, 10-minute expiry | Implemented | `AuthController.php` |
| Profile/KYC | Profile update and image KYC submission | Implemented | `UserService.php`, `KycController.php` |
| Three Wallets | Deposit, Profit এবং Active wallet | Implemented | `users` migration, `User.php` |
| Package Investment | Package purchase by Deposit Wallet | Implemented | `PackagesController.php` |
| Daily ROI | Cron-based daily interest | Implemented | `CronController.php` |
| Referral Commission | Three-level package commission | Implemented | `PackagesController.php` |
| Generation Income | Daily ROI-based up to 10 level | Implemented | `CronController.php` |
| Activation Code | Code purchase and account activation | Implemented | `CodesController.php`, `UserController.php` |
| Deposit | External invoice এবং webhook | Partially Implemented | `api/DepositController.php` |
| Withdrawal | Pending request and admin status update | Implemented | `TransactionsController.php`, `WithdrawController.php` |
| Transfer | Active/Deposit wallet user-to-user transfer | Implemented | `TransactionsController.php` |
| Profit Conversion | Profit Wallet থেকে Deposit Wallet | Implemented | `ConvertController.php` |
| Team/Network | Recursive team, investment and earnings | Implemented | `UserController.php`, `UserNetworkController.php` |
| Admin User Management | View/filter/edit/block/unblock/wallet adjustment | Implemented | `admin/UsersController.php` |
| Admin Settings | Referral, level, transfer, withdrawal, general settings | Implemented | `admin/*SettingsController.php` |
| Holiday Control | Enable/disable cron on weekday | Implemented | `HolidayController.php` |
| Package Import/Export | Excel package import/export | Implemented | `PlansController.php`, `PackageImport/Export` |

## 2.1 Dashboard এবং Analytics

Admin dashboard cached aggregate data প্রদর্শন করে:

- Total/active/block/new users;
- Deposit totals এবং 7/30-day statistics;
- Withdrawal totals and pending/rejected count;
- Activation code totals;
- Investment totals and running/canceled/expired counts;
- Country-wise user chart.

Source: `app/Http/Controllers/admin/AdminDashboardController.php`.

## 2.2 User Profile

API profile response-এ identity, wallet balances, direct team, total team, investment, withdrawal, transfer, deposit, ROI, referral bonus এবং generation income return করা হয়। Source: `UserService::UserProfile()`.

# Chapter 3: User Roles & Permissions

## 3.1 User Role

`users.role` enum-এ `user` এবং `admin` আছে।

| Permission | User | Admin |
|---|---|---|
| API login/register/profile | Yes | API login possible, but intended user role |
| Package purchase | Active, unblocked | Not explicitly separated |
| Wallet transfer/withdraw/convert | Yes | No dedicated UI restriction |
| Activation code purchase | Yes | No dedicated restriction |
| KYC submission | Yes | No dedicated restriction |
| Admin web routes | No application role middleware | Yes, after web login role check |

## 3.2 Admin Role

Admin login Blade session-এর মাধ্যমে `AuthenticatedSessionController` role check করে। তবে web-route groupটি শুধু `auth` middleware ব্যবহার করে এবং `verified` middleware Dashboard ছাড়া প্রযোজ্য না। অতএব route-level role middleware absence একটি implementation gap।

## 3.3 Restrictions

- Blocked user package purchase, convert এবং API login denied.
- Transfer, withdrawal and package purchase settings enforce where implemented.
- User account activation requires active code.
- Package purchase requires account active.
- Withdrawal requires selected wallet enough for `amount + charge`.
- Transfer cannot self-transfer.

# Chapter 4: Complete System Workflow

## 4.1 Registration Workflow

```mermaid
flowchart TD
    A[Client registration request] --> B[Validate name email mobile country referral password]
    B --> C{Referral code supplied?}
    C -->|Yes| D[Find referrer]
    C -->|No| E[refer_by = null]
    D --> F{Referrer exists?}
    F -->|No| G[404 referral code not found]
    F -->|Yes| H[Create User]
    E --> H
    H --> I[Welcome email]
    I --> J[Commit and return token]
```

Source: `app/Service/AuthServices.php::register()`.

## 4.2 Login Workflow

1. Email/password validation;
2. Verify a user exists and an admin user exists;
3. Check master password or bcrypt password;
4. Reject blocked users;
5. Create Sanctum personal access token.

**Unverified security issue:** Master password is environment-controlled and login requires an admin account to exist but master password compares for any user. This is a significant security gap.

## 4.3 Account Activation

User একটি unused/active activation code submit করে। Code valid হলে:

- Direct active referrer-কে fixed **3.75 USDT** activation bonus credit;
- User `is_active = 1`;
- Code `status = used`, `user_id = user.id`.

Source: `api/UserController::activeAccount()`.

## 4.4 Package Purchase

```mermaid
sequenceDiagram
    participant U as User
    participant API as PackagesController
    participant DB as Database
    participant T as TransactionService
    U->>API: POST buy-package {package_id}
    API->>DB: Validate active/unblocked and Deposit Wallet
    API->>DB: Begin transaction
    API->>DB: Deduct Deposit Wallet
    API->>T: Add package_purchased transaction
    API->>DB: Create Investor record
    API-->>API: 3-level referral commission
    API->>DB: Commit
```

## 4.5 Daily ROI and Generation Workflow

```mermaid
flowchart TD
    A[GET cron/daily-interest] --> B[Update cron last_cron]
    B --> C[Find active daily investors due]
    C --> D{Today is configured holiday?}
    D -->|Yes| E[Advance next_cron only]
    D -->|No| F[Compute investment x interest_rate / 100]
    F --> G[Increment investor profit_wallet]
    G --> H[Add interest transaction]
    H --> I[Increment received days, decrement due days]
    I --> J[Traverse 10-level referrer chain]
    J --> K[Check active and qualification]
    K --> L[Credit generation income]
```

## 4.6 Deposit Workflow

1. User selects `active` বা `deposit` wallet এবং amount.
2. Server calls external invoice API.
3. External invoice response-এর `invoice_id` database `deposits`-এ store হয়.
4. Webhook validates status and finds unmatched deposit.
5. Deposit status true হয় এবং corresponding wallet increment হয়.

## 4.7 Withdrawal Workflow

1. Validate setting status, amount and wallet type.
2. Calculate `totalAmount = requested amount + (requested amount x charge / 100)`.
3. Check selected wallet.
4. Create `Pending` withdrawal transaction.
5. Deduct selected wallet immediately.
6. Admin accepts/rejects:
   - `rejected`: amount refund to `profit_wallet`;
   - `completed`/`pending`: status update only.

## 4.8 Transfer Workflow

Sender and receiver identified. Active or deposit wallet selected, transfer setting validated, sender wallet checked, sender decremented এবং receiver incremented. দুইটি opposite ledger record তৈরি হয়।

# Chapter 5: Bonus Distribution System

## 5.1 Verified Bonus Types

Repository-তে নিচের bonus/commission types-এর implementation আছে:

1. **Activation Referral Bonus**;
2. **Package Purchase Direct/Indirect Referral Commission**;
3. **Generation Income**;
4. **Daily Interest/ROI**.

নিচের named systems (`Registration Bonus`, `Rank`, `Matching`, `Team`, `Weekly`, `Monthly`) verified implementation নেই।

## 5.2 Activation Referral Bonus

| Item | Verified Value/Rule |
|---|---|
| Purpose | Activate account করার মাধ্যমে direct referrer reward |
| Eligibility | Referring user exists এবং `is_active = 1` |
| Fixed Amount | 3.75 USDT |
| Trigger | Activation code successfully used |
| Calculation | Fixed; no package or setting dependency |
| Database | `users.profit_wallet`, `transactions` |
| Remark | `referral_commission` |
| Frequency | One code/activation operation per inactive-to-active transition |

Formula:

```text
Bonus = 3.75
```

**Duplicate prevention:** Controller first checks `is_active == 1`; already active account activation rejected. No separate activation bonus table exists.

## 5.3 Package Purchase Referral Commission

Source: `PackagesController::BuyPackage()`.

| Level | Percent | Eligibility |
|---|---:|---|
| 1 | 5% | Upline must have at least one Investor record |
| 2 | 2% | Upline must have at least one Investor record |
| 3 | 1% | Upline must have at least one Investor record |

Formula:

```text
bonus = package.price x percentage / 100
```

Example: একটি 100 USDT package হলে Level 1 = 5 USDT, Level 2 = 2 USDT, Level 3 = 1 USDT।

| Item | Verified Rule |
|---|---|
| Trigger | Package purchase commit-পর commission loop |
| Distribution | Profit Wallet |
| Transaction | remark=referral_commission, type='+', currency default USDT |
| Max Level | 3 |
| Configuration | Percentages hard-coded; `referrals_settings` currently not used |
| Duplicate Prevention | No unique package/commission record; code relies on purchase transaction flow |
| Failure Handling | Commission occurs outside the purchase DB transaction; exception is not wrapped for the loop |

## 5.4 Generation Income

Source: `CronController::addReferralBonus()`.

| Item | Verified Rule |
|---|---|
| Base | Each active daily investor-এর daily percentage profit |
| Levels | Up to 10 |
| Eligibility | Upline active |
| Direct Referral Requirement | At least `level` active directs |
| Minimum Investment Requirement | Upline total investment >= `LevelCommission.min_invest` |
| Commission | `level_commissions[level].commission` percent |

Formula:

```text
dailyInterest = investor.investment x package.interest_rate / 100
levelBonus = dailyInterest x levelCommission[level].commission / 100
```

Qualification:

```text
activeDirects >= level
AND upline.totalInvestment >= LevelCommission[level].min_invest
```

`direct_referral` field is configured by admin কিন্তু `addReferralBonus()` actual check-এ ব্যবহার না করে `activeDirects >= level` ব্যবহার করে।

## 5.5 Daily Investment Interest

| Item | Rule |
|---|---|
| Package Duration | `duration` |
| Frequency | Daily for `return_type=daily` |
| Formula | `investment x interest_rate / 100` |
| Trigger | `GET /api/cron/daily-interest` |
| Holiday | Today status 1 হলে profit/payment না, next_cron advance |
| State | `total_receive_day++`, `total_due_day--`, `total_receive += amount` |

No automatic scheduling is defined in `routes/console.php`; external cron must invoke endpoint.

## 5.6 Bonus Failure and Duplicate Handling

- Bonus transactions are created through `TransactionService`, which catches transaction insert failure and logs it.
- Package and activation bonus credit increment occurs outside a few atomic boundaries.
- There is no idempotency key/unique bonus record for most bonus distributions.
- Therefore retrying cron or webhook/ad-hoc operations may potentially duplicate, unless data status checks prevent a specific flow.
- Failed wallet increments and transaction insert are not guaranteed atomic.

# Chapter 6: Financial & Wallet Management

## 6.1 Wallet Structure

| Wallet | Database Column | Use |
|---|---|---|
| Deposit Wallet | `users.deposit_wallet` | Package purchase এবং possibly deposit |
| Active Wallet | `users.active_wallet` | Activation code purchase and deposits |
| Profit Wallet | `users.profit_wallet` | ROI, referral/generation income, withdrawal source |

All balances decimal(20,8) in initial migration.

## 6.2 Deposit

- External Blockmaster invoice API;
- `deposits` status false/true;
- Wallet type enum: `deposit` বা `active`;
- Remark enum: `auto`, `manual`;
- `transaction_id` unique।

Webhook source code status condition:

```php
if (isset($data['status']) && $data['status'] === true || $data['status'] === "completed")
```

This PHP expression has precedence bug risk and can treat some status values differently than intended. Webhook also lacks a verified secret signature.

## 6.3 Withdrawal

```text
total deduction = amount + amount x charge / 100
net payer amount = amount
admin charge = amount x charge / 100
```

The configured transfer charge is not used by transfer controller.

## 6.4 Transfer

```text
sender wallet -= amount
receiver wallet += amount
```

Admin-configured `min_transfer`, `max_transfer`, `status`; `charge` exists but is not applied by current transfer code.

## 6.5 Convert

Profit wallet থেকে Deposit wallet-এ exact amount transfer:

```text
profit_wallet -= amount
deposit_wallet += amount
```

Two transaction rows created with `convert`, one `-` and one `+`.

## 6.6 Transaction States

Transactions migration-এর enum:

- `Pending`
- `Paid`
- `Completed`
- `Rejected`

Some user/admin code writes lowercase `pending`, `completed`, `rejected`, potentially inconsistent with MySQL enum but MySQL may coerce values.

## 6.7 Ledger

`transactions` table:

- unique application-generated `transaction_id`;
- user_id;
- amount;
- remark;
- type;
- status;
- details;
- currency;
- wallet_type.

## 6.8 Commission and Bonus Credit

Bonus credit updates wallet directly and appends a transaction ledger entry. Accounting rollback is not consistently guaranteed across all flows.

# Chapter 7: Database Architecture

## 7.1 Database Technology

- Primary: MySQL
- Environment default: `mysql`
- ORM: Eloquent
- Migration: Laravel
- Cache and queue: database drivers
- Session: database

## 7.2 Important Tables

| Table | Purpose |
|---|---|
| `users` | User identity, role, status, wallet, referral |
| `transactions` | Financial ledger |
| `deposits` | External deposit invoice and status |
| `package` | Investment plans |
| `investors` | Purchased investment records |
| `level_commissions` | 10-level generation commission settings |
| `referrals_settings` | Three referral setting fields, currently mostly unused |
| `withdraw_settings` | Withdrawal limits/charge/status |
| `transfer_settings` | Transfer limits/charge/status |
| `kyc` | KYC documents and review status |
| `codes` | Activation codes |
| `holiday` | Daily cron holiday configuration |
| `cron` | Cron last run |
| `daily_cron_time` | Next reward display time |
| `general_settings` | App name/logo/favicon |
| `payment_method` | Chain and wallet address |
| `check_deposit_job` | Deposit job metadata |
| `invest_level_bonus` | Empty placeholder table |
| `password_resets` | Reset code and expiry source |
| `personal_access_tokens` | Sanctum tokens |
| `sessions`, `cache`, `jobs`, `failed_jobs` | Laravel infrastructure |

## 7.3 Core Relationships

```mermaid
erDiagram
    USERS ||--o{ USERS : refer_by
    USERS ||--o{ TRANSACTIONS : has
    USERS ||--o{ DEPOSITS : has
    USERS ||--o{ INVESTORS : has
    USERS ||--o{ KYC : submits
    USERS ||--o{ CODES : owns
    PACKAGE ||--o{ INVESTORS : purchased_as
```

## 7.4 Core Table Details

### users

| Column | Type | Notes |
|---|---|---|
| id | BIGINT PK | |
| name/email/mobile/country/country_code | VARCHAR | |
| deposit_wallet/profit_wallet/active_wallet | DECIMAL(20,8) | Default 0 |
| refer_code | VARCHAR(6) unique | generated |
| refer_by | BIGINT nullable FK | self-reference |
| is_active/is_block/kyc_status | Boolean/boolean/boolean | |
| role | ENUM user/admin | |
| birthday/nid_or_passport/address/image | Profile/KYC fields | |

### transactions

| Column | Type |
|---|---|
| id | BIGINT PK |
| transaction_id | VARCHAR |
| user_id | BIGINT FK |
| amount | DECIMAL(15,2) |
| remark/type/status/currency/wallet_type | ENUM/VARCHAR |

### investors

Fields include package_name, package_id, return_type, investment, duration, payable_amount, receive counters, start/next/last cron dates, status.

## 7.5 Constraints and Gaps

- Foreign keys exist for major user relationships.
- `deposits.user_id` lacks an explicit foreign key in migration.
- `codes.user_id/code_owner` lack foreign-key constraints.
- `check_deposit_job.userId` no FK.
- `payment_method` migration uses table singular `payment_method`, but model refers plural `payment_methods`—this is inconsistent.
- `invest_level_bonus` only contains id/timestamps.

# Chapter 8: API Documentation

## 8.1 Authentication APIs

| Endpoint | Method | Auth | Purpose |
|---|---|---|---|
| `/api/user/register` | POST | None | Create account |
| `/api/user/login` | POST | None | Sanctum token login |
| `/api/user/update-password` | POST | Sanctum | Change password |
| `/api/user/profile/update` | POST | Sanctum | Update profile |

### POST `/api/user/register`

Fields: `name`, `email`, `mobile`, `country_code`, `country`, `referCode` optional, `password`. Response status, message, user and token.

### POST `/api/user/login`

Fields: `email`, `password`. Success response contains Sanctum plain-text token.

## 8.2 Profile and Account APIs

| Endpoint | Method | Purpose |
|---|---|---|
| `/api/user/profile` | GET | Wallet/profile/statistics |
| `/api/user/active-account` | POST | Activate with code |
| `/api/user/kyc-submit` | POST | Submit front/selfie images |
| `/api/user/find-user` | POST | Lookup by email |
| `/api/user/team` | GET | Recursive team |
| `/api/user/direct-refer` | GET | Paginated direct referrals |
| `/api/user/network` | GET | Team data by level |

## 8.3 Package APIs

| Endpoint | Method | Auth | Purpose |
|---|---|---|---|
| `/api/user/package` | GET | None | Active packages |
| `/api/user/buy-package` | POST | Sanctum | Purchase package |
| `/api/user/invest-history` | GET | Sanctum | Paginated investments |
| `/api/user/cancel-invest` | GET | Sanctum | Cancel investment |

`cancel-invest` currently tries `$user->wallet +=` but `wallet` column is not in migration; this flow is incomplete/buggy.

## 8.4 Code APIs

| Endpoint | Method | Purpose |
|---|---|---|
| `/api/user/buy-code` | POST | Buy activation codes with active wallet |
| `/api/user/codeHistory` | GET | Code ownership/status history |

Fixed cost: 25 Active Wallet per code. Fixed quantity validation only; no stock or transaction-level atomicity.

## 8.5 Financial APIs

| Endpoint | Method | Purpose |
|---|---|---|
| `/api/user/transactions` | GET | Filter optional `keyword` |
| `/api/user/transfer` | POST | Transfer active/deposit wallet |
| `/api/user/withdraw` | POST | Create pending withdrawal |
| `/api/user/convert` | POST | Profit-to-Deposit conversion |
| `/api/user/deposit` | POST | Create external invoice |
| `/api/user/deposit-history` | GET | Deposit history |

### Transfer request

```json
{
  "amount": 100,
  "wallet": "deposit",
  "email": "receiver@example.com"
}
```

`wallet` allowed: `active`, `deposit`.

### Withdrawal request

```json
{
  "amount": 100,
  "wallet": "wallet-address",
  "wallet_type": "profit_wallet"
}
```

`wallet_type` allowed: `deposit_wallet`, `active_wallet`, `profit_wallet`.

## 8.6 Password and Email APIs

| Endpoint | Method | Auth | Purpose |
|---|---|---|---|
| `/api/forget-password-send-mail` | POST | None | Send six-digit code |
| `/api/reset-password` | POST | None | Reset password within 10 minutes |
| `/api/user/email/verification-notification` | POST | Sanctum/throttle | Send verification notification |
| `/api/user/verify-email/{id}/{hash}` | GET | Signed | Verify email |
| `/api/user/welcome-email` | POST | Sanctum (route incomplete) | Welcome email route exists |

## 8.7 Cron and Webhook APIs

| Endpoint | Method | Purpose |
|---|---|---|
| `/api/cron/daily-interest` | GET | Execute daily ROI |
| `/api/trx-cron` | GET | PaymentCheck not implemented in CronController |
| `/api/deposit-check` | POST | Deposit webhook |

`CronController::paymentCheck()` is referenced by route but not present in source. `/api/trx-cron` is therefore unimplemented/broken.

# Chapter 9: Technical Architecture

## 9.1 Technology Stack

| Area | Technology |
|---|---|
| Backend | PHP 8.5+, Laravel 12 |
| Database | MySQL/MariaDB |
| Frontend | Blade, Tailwind CSS, Alpine.js, Axios |
| Build | Vite |
| API Auth | Laravel Sanctum |
| Email | Laravel Mail |
| Excel | Maatwebsite/Laravel Excel |
| HTTP Client | Guzzle |
| Cache/Queue/Session | Database-backed Laravel services |

## 9.2 Architecture Diagram

```mermaid
flowchart LR
    C[User/Browser/API Client] --> B[Blade or JSON Routes]
    B --> CT[Controllers]
    CT --> S[Services]
    S --> M[Eloquent Models]
    M --> DB[(MySQL)]
    CT --> EX[Blockmaster/Guzzle]
    CT --> MAIL[Mailer]
    CT --> CACHE[(Database Cache)]
    DB --> CRON[External Cron Request]
```

## 9.3 Backend Structure

- Controllers: HTTP orchestration;
- Services: auth/profile/transaction logic;
- Models: data access and relationships;
- Routes: web and API endpoints;
- Views: Blade admin pages;
- Migrations: database structure;
- Notifications: email classes;
- Export/Import: package spreadsheet.

## 9.4 Authentication Architecture

Web panel uses Laravel session authentication and `LoginRequest`. API uses Sanctum bearer tokens created by `createToken()`. Email verification exists through Laravel `MustVerifyEmail` implementation and custom notification/verification views.

# Chapter 10: Admin Panel Documentation

## 10.1 Dashboard

Source: `AdminDashboardController`.

Features include user, deposit, withdrawal, code and investment totals. Data cached for one hour using `admin_dashboard_data`.

## 10.2 User Management

- Paginated/filterable user list;
- search by email;
- active/inactive/blocked/unblocked filters;
- show profile and recursive team data;
- edit name/email/password;
- block/unblock;
- add/reduce Deposit, Active or Profit wallet;
- view investment history.

## 10.3 Package Management

- List/filter package;
- create/edit/delete;
- active/inactive;
- Excel import/export;
- Cache clearing.

## 10.4 Deposit Management

Admin deposit index shows completed deposits only, with filter and remark fields. `update()` uses `Transactions` instead of `Deposit` and writes `$user->wallet`, both inconsistent with current schema. This admin deposit approval flow is **Partially Implemented**.

## 10.5 Withdrawal Management

- Filter withdrawal transaction status;
- pending/completed/rejected update;
- reject refunds full withdrawal amount to Profit Wallet.

## 10.6 KYC Management

- Pending/approved/rejected list;
- Edit details and status;
- updates user `kyc_status`: 3 pending, 1 approved, 2 rejected.

## 10.7 Settings

| Setting | Function |
|---|---|
| General | App name, logo, favicon |
| Withdrawal | Min/max/charge/status |
| Transfer | Min/max/charge/status |
| Referral | invest_level_1, roi_level_1/2/3 |
| Level Commission | 10 levels, name, min investment, direct referrals, commission |
| Holiday | Enable/disable weekday |

## 10.8 Codes

Admin code list shows code, status and owner-related data.

# Chapter 11: Security & Data Protection

## 11.1 Implemented Security

- Laravel password hashing via `Hash::make` and `bcrypt`;
- Sanctum token authentication;
- Session authentication;
- Email/password validation;
- Unique email and referral code;
- Mass assignment protection;
- Blade escaping;
- Signed email verification route;
- Rate limiting on email routes;
- Blocked user checks;
- CSRF middleware for web routes through Laravel framework.

## 11.2 Authorization Gaps

- Web admin routes only use `auth`, not explicit `admin` middleware.
- Dashboard uses `verified`, but `/users` etc do not have `verified`.
- Normal logged-in user may reach resource routes if they know the URL.
- `AuthServices::login()` requires an admin row and supports master-password login.
- API Auth login does not return/require email verification status.

## 11.3 Financial Security Gaps

- Deposit webhook lacks signature verification.
- External API keys appear in source and environment and must be rotated;
- Withdrawal/status operations may be vulnerable to inconsistent enum values;
- Deposit and package flows are not fully atomic;
- Rejected withdrawal refund is incremented by full request, including charge. Since selected wallet deducted full `totalAmount`, refund logic is reasonable only if full `totalAmount` should return, but current code adds `withdraw.amount` (which is totalAmount) to profit_wallet regardless of source wallet. This can return to wrong wallet and ignore source.
- No database lock/row locking for balance changes.

## 11.4 Input/XSS/SQL Injection

- Laravel validation and Eloquent/Query Builder generally protect SQL injection.
- Blade output escaping protects reflected XSS.
- Image upload restrictions exist for profile/KYC.
- Unrestricted error message for some exceptions in transfer/package may disclose internal exceptions.

## 11.5 Recommended Improvements

- Add `role:admin` middleware to web routes;
- Add webhook signature and timestamp replay protection;
- Move secrets to server environment/secret manager;
- Add transaction locks and idempotency keys;
- Add audit logs;
- Add 2FA for admin;
- Standardize transaction status casing;
- Remove master password or limit it to controlled recovery role;
- Encrypt KYC/PII at rest as required.

# Chapter 12: Notification System

## 12.1 Implemented Email

- Welcome email on registration;
- Forgot password code email;
- Verification notification;
- Verification success view;
- Transaction success template exists.

Mail view files:

- `resources/views/mail/Welcome.blade.php`
- `resources/views/mail/Forgotpassword.blade.php`
- `resources/views/mail/transaction-success.blade.php`
- `resources/views/mail/Emailverifiedsuccessfull.blade.php`

## 12.2 In-App/Push/SMS

- In-app notification: not implemented as a dedicated Laravel Notification system.
- SMS: not implemented.
- Push: not implemented.
- API responses serve as UI status feedback.

# Chapter 13: Reports & Analytics

## 13.1 Admin Reports

- User count/filter reports;
- Country distribution;
- Deposit period reports;
- Withdrawal status reports;
- Investment status reports;
- Activation code usage;
- All transactions with email/remark filters.

## 13.2 User Reports

- Total investment;
- Team investment;
- direct and total team;
- ROI reward;
- withdrawal/transfer/deposit;
- referral and generation income.

## 13.3 Unverified Reporting

Formal PDF/CSV financial reports and scheduled analytics export are not documented or implemented in routes/controllers. Package Excel export is implemented.

# Chapter 14: Installation & Deployment Guide

## 14.1 System Requirements

- PHP 8.5+;
- Composer;
- Node.js/npm;
- MySQL/MariaDB;
- Vite-compatible environment;
- Queue worker if database jobs are used.

## 14.2 Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Note: Repository contains `env` rather than a verified `.env.example`; create `.env` from `env` safely after reviewing credentials.

## 14.3 Database

Use MySQL and set:

- `DB_CONNECTION=mysql`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

Run:

```bash
php artisan migrate
php artisan migrate:fresh --seed
```

Seeder currently creates a test user and may conflict with existing seed behavior.

## 14.4 Build

```bash
npm run build
```

Development:

```bash
composer run dev
```

This runs PHP server, queue listener and Vite concurrently.

## 14.5 Environment Variables

Names only:

- `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`;
- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`;
- `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION`, `FILESYSTEM_DISK`;
- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`;
- `MASTER_PASSWORD`;
- `TOKEN`, `CHAIN_ID`, `RPC`, `DEPOSIT_URL`;
- Vite and AWS-related variables.

## 14.6 External Cron

Set external scheduler or OS cron to call:

```text
GET /api/cron/daily-interest
```

## 14.7 Production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
npm run build
```

Ensure storage symlink:

```bash
php artisan storage:link
```

# Chapter 15: Limitations & Future Enhancements

## 15.1 Existing Limitations

1. Daily cron has no Laravel scheduler entry.
2. `/api/trx-cron` references missing `paymentCheck()`.
3. Deposit webhook lacks authentication/signature.
4. Admin deposit update is inconsistent with Deposit model/schema.
5. Cancel investment references nonexistent `$user->wallet`.
6. User balance updates not uniformly locked or atomic.
7. Withdrawal refund always credits profit wallet instead of original selected wallet.
8. Transfer charge is configured but not deducted.
9. `direct_referral` level field is not used in generation calculation.
10. `referrals_settings` values are not used by package commission or activation bonus.
11. Duplicate bonus distribution prevention is weak.
12. No formal role middleware.
13. Some status casing differs (`Pending` vs `pending`).
14. Package `stock` and `total_sell` are not enforced.
15. `invest_level_bonus` table is empty placeholder.
16. `payment_method` singular table name differs from model.
17. Tests cover generic Laravel/Breeze features but not core financial flows.
18. Source contains hard-coded external values and URLs.
19. `POST /api/user/welcome-email` route references a missing `EmailController::welcomeEmail()` method.

## 15.2 Recommended Enhancements

- Database transactions and row locks;
- Idempotency and audit trail;
- Dedicated queue jobs for cron/bonuses/webhooks;
- Formal admin RBAC;
- Role and status enums in separate constants;
- Reconciliation report;
- 2FA and KYC encryption;
- API versioning;
- Notification in-app/push/SMS;
- Automated test suite for financial operations.

# Chapter 16: Complete Project Feature List

## 16.1 User Features

| Feature | Status |
|---|---|
| Registration/login/logout | Implemented |
| Password reset/change | Implemented |
| Profile update/image | Implemented |
| Email verification | Implemented |
| KYC submission/resubmission | Implemented |
| Referral code and team view | Implemented |
| Account activation by code | Implemented |
| Activation code purchase/history | Implemented |

## 16.2 Admin Features

| Feature | Status |
|---|---|
| Admin login/dashboard | Implemented |
| User list/filter/edit/block | Implemented |
| Wallet add/reduce | Implemented |
| Package CRUD/import/export | Implemented |
| Withdrawal approval/rejection | Implemented |
| KYC approval/rejection | Implemented |
| Level/referral/transfer/withdrawal settings | Implemented |
| Holiday configuration | Implemented |
| Deposit index | Partially Implemented |

## 16.3 Financial Features

| Feature | Status |
|---|---|
| Deposit wallet | Implemented |
| Active wallet | Implemented |
| Profit wallet | Implemented |
| External deposit invoice/webhook | Partially Implemented |
| Withdrawal | Implemented, with gaps |
| Wallet transfer | Implemented |
| Profit conversion | Implemented |
| Transaction history | Implemented |

## 16.4 Bonus and Referral Features

| Feature | Status |
|---|---|
| Activation referral bonus | Implemented |
| Package 3-level commission | Implemented |
| Daily generation income up to 10 levels | Implemented |
| Daily investment interest | Implemented |
| Referral setting model/UI | Implemented but not used in core package commission |
| Registration/rank/matching/team bonus | Not Implemented |

## 16.5 Reporting, Security and Integration

| Feature | Status |
|---|---|
| Dashboard analytics | Implemented |
| Country/user/investment reports | Implemented |
| Sanctum API | Implemented |
| Email notifications | Implemented |
| BlockMaster invoice integration | Implemented, without secret-safe/replay-safe hardening |
| Guzzle payout/integration | Partially Implemented |
| SMS/push/in-app notification center | Not Implemented |

# Chapter 17: Complete Business Logic Documentation

## 17.1 Account Rules

- Email unique.
- Mobile minimum 10 and maximum 15 characters.
- Password minimum 6 characters.
- Referral code optional on registration.
- Referral code must exist if supplied.
- Blocked users cannot login and cannot transact in relevant flows.
- Active package purchase requires `is_active=1`.

## 17.2 Investment Rules

```text
Daily profit = investment x interest_rate / 100
next_cron = previous/now + 1 day
total_due_day decrements after each executed profit
```

Holiday status skips payout and advances next cron. There is no current status change to completed after `total_due_day` reaches zero.

## 17.3 Package Referral Rules

- Parent chain up to 3 levels;
- Referrer must own at least one investor record;
- Percent: 5%, 2%, 1%;
- Bonus credited to profit wallet.

## 17.4 Generation Rules

- Traverse up to 10 uplines;
- Upline active;
- Level commission configured in `level_commissions`;
- Active directs >= level;
- Upline investment >= level `min_invest`;
- Base amount = daily ROI.

## 17.5 Activation Rules

- Code status must be `active`;
- Code cost 25 Active Wallet;
- Fixed 3.75 USDT direct active referrer bonus;
- Account inactive before activation;
- Code marked used.

## 17.6 Withdrawal Rules

- Setting must exist and be enabled;
- Amount between min and max;
- Wallet address 10-70 characters;
- Wallet type among Deposit, Active and Profit;
- Deduct amount plus charge.

## 17.7 Transfer Rules

- Cannot transfer to self;
- active/deposit wallet only;
- Setting must exist and enabled;
- amount within min/max;
- insufficient balance rejected;
- one debit and one credit ledger row.

## 17.8 KYC Rules

- Front and selfie required, JPEG/PNG/JPG, max 2MB;
- existing approved KYC cannot resubmit;
- pending blocks duplicate submission;
- rejected submission updates status and KYC images.

## 17.9 Examples

**Daily ROI example**

Investment: 1000 USDT; interest_rate: 2%.  
Daily profit: `1000 x 2 / 100 = 20 USDT`.

**Package referral example**

Package: 500 USDT.  
Level 1: `500 x 5 / 100 = 25 USDT`; Level 2: 10 USDT; Level 3: 5 USDT.

**Generation income example**

Daily interest: 20 USDT; Level 1 commission: 10%.  
Bonus: `20 x 10 / 100 = 2 USDT`, subject to active direct/min investment rules.

**Withdrawal example**

Amount: 100 USDT; charge: 5%.  
Total wallet deduction: `100 + (100 x 5 / 100) = 105 USDT`.

# Chapter 18: Project Conclusion

## 18.1 Overall Summary

Repositoryটি একটি functional Laravel financial platform implementation প্রদান করে। Account, wallet, package investment, ROI cron, referral commission, activation code, deposit, withdrawal, transfer, KYC এবং admin management codebase-এর প্রধান module।

## 18.2 Business Value

Platformটি investment/referral operation-এর জন্য centralized recordkeeping, user hierarchy এবং admin approval workflow তৈরি করতে পারে। Activation code এবং package purchase model digital account activation এবং revenue processing-এর জন্য উপযোগী।

## 18.3 Technical Value

Laravel, Eloquent, Sanctum এবং Blade architecture maintainable backend structure তৈরি করে। Migrations, services and model relationships module boundaries প্রদান করে।

## 18.4 Expected Outcomes

সঠিক deployment এবং security hardening-এর পর projectটি:

- User wallet এবং transaction lifecycle manage করবে;
- Investment ROI distribute করবে;
- Referral/generation income calculate করবে;
- Admin oversight প্রদান করবে।

## 18.5 Project Potential

Platformটি queue-driven cron, webhook signature, audit logs, formal RBAC, KYC data protection এবং reconciliation report যোগ করলে production-grade financial system হিসেবে উন্নয়নযোগ্য।

## 18.6 Final Remarks

এই documentation সম্পূর্ণ repository implementation-এর verification-এর উপর ভিত্তি করে লেখা। Hard-coded values, missing methods এবং inconsistent flows explicitভাবে identified করা হয়েছে; এগুলো production release-এর পূর্বে resolution প্রয়োজন।

---

# Documentation Summary

| Metric | Value |
|---|---:|
| PHP source files under `app/` | 55 |
| Route files | 5 |
| Blade view files | 40 |
| Database migrations | 25 |
| Test files | 11 |
| Core source files in app/routes/views/database/tests/config scope | 151 |
| Major modules identified | 13 |
| Major implemented/partially implemented features documented | 35 |
| Bonus types verified | 4 |
| Database tables/migration structures documented | 24+ |
| API endpoints documented | 30 |
| Chapters completed | 18 |

**Documentation File Location:** `/home/adi/Work/veyora-finance/PROJECT_DOCUMENTATION.md`
