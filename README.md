# Loan Application and Approval Management System
### Kebbi State Home Savings & Loans Ltd

This is a complete, ready-to-run Laravel 11 project (framework skeleton + application
code already merged). You do not need to copy any files — just install dependencies
and run migrations.

## 1. Install PHP dependencies

Open a terminal in this folder (e.g. `C:\wamp64\www\kebbi-loan-app`) and run:

```
composer install
```

## 2. Set up your environment

```
copy .env.example .env
php artisan key:generate
```

Open `.env` and set your database details to match phpMyAdmin/WAMP:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kebbi_loans
DB_USERNAME=root
DB_PASSWORD=
```

Create the `kebbi_loans` database in phpMyAdmin first (empty database, no tables needed).

```
php artisan storage:link
```

## 3. Migrate and seed

```
php artisan migrate
php artisan db:seed
```

This creates 4 demo accounts (all password `Password123!`):

| Role          | Email                              |
|---------------|-------------------------------------|
| Admin         | admin@kebbihomesavings.com          |
| Loan Officer  | officer@kebbihomesavings.com        |
| Approver      | approver@kebbihomesavings.com       |
| Applicant     | applicant@kebbihomesavings.com      |

It also seeds 3 sample loan products (Home Renovation, Salary Advance, Mortgage).

**Change/remove these before deploying to production.**

## 4. Run it

```
php artisan serve
```

Visit `http://localhost:8000/login`.

## How the workflow works

1. **Applicant** registers (self-service, always as `applicant` role), applies for a
   loan against a product, uploads supporting documents, and adds guarantor details.
2. **Loan Officer** sees new applications, opens one (which auto-assigns it to them and
   marks it `under_review`), and either **recommends** it (with remarks) or **rejects**
   it outright.
3. **Approver/Manager** sees recommended applications, and either **approves** (setting
   final amount / interest rate / tenure — which can differ from what was requested)
   or **rejects**. Approving auto-generates a full monthly repayment schedule
   (`app/Services/RepaymentScheduleService.php`, flat-rate interest).
4. Approver can mark an approved loan as **disbursed**.
5. Loan Officer / Approver / Admin can record repayments against each installment from
   the repayment schedule screen.
6. **Admin** manages staff accounts (create Loan Officers/Approvers/Admins, suspend
   users), manages loan products (interest rate, min/max amount, tenure), and has
   read-only oversight of every application with full audit trail and dashboard stats.
7. Every state change is logged to `loan_audit_trails` and shown as a timeline on the
   application detail page. Applicants get an in-app notification (`app_notifications`)
   at each major milestone.

## What's custom-built (not default Laravel)

- `app/Models/*` — User (role/status), LoanProduct, LoanApplication, LoanDocument,
  LoanAuditTrail, RepaymentSchedule, AppNotification
- `app/Http/Controllers/*` — Auth (Login/Register), Applicant, LoanOfficer, Approver,
  Admin, Repayment
- `app/Http/Middleware/EnsureUserHasRole.php` — route-level role gating (`role:admin`
  etc, registered as `role` alias in `bootstrap/app.php`)
- `app/Services/RepaymentScheduleService.php` — flat-rate monthly repayment schedule
  generator
- `database/migrations/0001_01_01_000003` through `000008` — loan_products,
  loan_applications, loan_documents, loan_audit_trails, repayment_schedules,
  app_notifications
- `database/seeders/DatabaseSeeder.php` — demo staff/applicant accounts + loan products
- `resources/views/*` — all Blade views, Tailwind CDN styled in Kebbi green/orange
- `routes/web.php` — all application routes

Everything else (`vendor/`, config, default providers) is the standard Laravel 11
skeleton pulled from `laravel/laravel`.

## Suggested next steps (not included — tell me if you want these built)

- Email notifications (Laravel Notifications + Mail) in addition to in-app ones
- PDF loan offer letter / approval letter generation
- Admin reports/export (CSV/Excel) of disbursed loans and repayment performance
- Multi-level approval (e.g. Manager → Board for large amounts)
- Two-factor auth for staff accounts
