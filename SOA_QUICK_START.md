# SOA Module - Quick Start Guide

## What's Implemented

A complete Statement of Account (SOA) module for the Glamour cosmetics platform with:

✅ **Models**
- `StatementOfAccount` - Manages SOA records
- `Order` - Tracks customer orders  
- Updated `User` model with relationships

✅ **Database**
- Migration for `orders` table
- Migration for `statement_of_accounts` table
- Sample data seeder with 4 test customers

✅ **Email System**
- `StatementOfAccountMail` - Mail class
- Email template with professional formatting
- Mailtrap integration for sandbox testing

✅ **Jobs & Queues**
- `SendStatementOfAccountJob` - Queued job with 5-second delays
- Database queue configuration
- Automatic SOA status tracking

✅ **API Controller**
- `StatementOfAccountController` with routes for:
  - Listing SOAs
  - Viewing details
  - Sending single email
  - Sending bulk emails with delays

✅ **Frontend (Inertia + Vue 3)**
- SOA Index page with customer list and bulk selection
- SOA Show page with detailed view
- AppLayout component with sidebar navigation

✅ **Documentation**
- Complete implementation guide (SOA_IMPLEMENTATION_GUIDE.md)
- This quick reference

---

## 🚀 Getting Started (5 Steps)

### 1. Update `.env` with Mailtrap
```bash
# Get credentials from mailtrap.io
MAIL_MAILER=smtp
MAIL_HOST=live.smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@glamour.com"
MAIL_FROM_NAME="Glamour Cosmetics"

QUEUE_CONNECTION=database
```

### 2. Run Migrations
```bash
php artisan migrate
```

### 3. Seed Sample Data
```bash
php artisan db:seed --class=OrderSeeder
```

Or with DatabaseSeeder:
```bash
php artisan db:seed
```

### 4. Start Queue Worker
```bash
php artisan queue:listen --timeout=0
```

### 5. Visit SOA Module
- Navigate to `/soa` in your browser
- Select customers and send bulk emails
- Check Mailtrap inbox for received emails

---

## 📁 File Structure

```
app/
├── Http/Controllers/StatementOfAccountController.php
├── Jobs/SendStatementOfAccountJob.php
├── Mail/StatementOfAccountMail.php
└── Models/
    ├── StatementOfAccount.php
    ├── Order.php
    └── User.php (updated)

resources/
├── js/Pages/SOA/
│   ├── Index.vue (list & bulk send)
│   └── Show.vue (detail view)
├── js/Layouts/AppLayout.vue (sidebar layout)
└── views/emails/statement-of-account.blade.php

database/
├── migrations/
│   ├── *_create_statement_of_accounts_table.php
│   └── *_create_orders_table.php
└── seeders/OrderSeeder.php

routes/web.php (updated with SOA routes)
```

---

## 🔑 Key Features

### Bulk Send with Delays
- Select multiple customers
- Click "Send Bulk SOA"
- Each email sent with 5-second delay
- All queued in database table `jobs`

Example dispatch:
```php
// Customer 1: now
SendStatementOfAccountJob::dispatch($user1, $soa1)->delay(now()->addSeconds(0));

// Customer 2: +5 seconds
SendStatementOfAccountJob::dispatch($user2, $soa2)->delay(now()->addSeconds(5));

// Customer 3: +10 seconds
SendStatementOfAccountJob::dispatch($user3, $soa3)->delay(now()->addSeconds(10));
```

### Email Template
Professional HTML email with:
- Customer greeting
- Billing period
- Order table (ID, product, amount, status, date)
- Total amount due
- CTA button
- Professional signature

### Status Tracking
- Track each SOA as "draft" or "sent"
- View send timestamps
- Check sending history

---

## 📊 Routes

```
GET    /soa              - List all SOAs
GET    /soa/{soa}        - View SOA details  
POST   /soa/{soa}/send   - Send single email
POST   /soa/bulk/send    - Send bulk with delays
```

---

## 🧪 Testing with Mailtrap

1. Create free account: [mailtrap.io](https://mailtrap.io)
2. Create project "Glamour Cosmetics"
3. Get SMTP credentials from Integrations → Laravel
4. Update `.env`
5. Send test SOA from `/soa`
6. Check **Inboxes → Testing** in Mailtrap dashboard

---

## 🔧 Troubleshooting

### Emails not sending
```bash
# Check queue worker
php artisan queue:listen

# Check jobs table
php artisan tinker
>>> DB::table('jobs')->get();

# Check failed jobs
php artisan tinker
>>> DB::table('failed_jobs')->get();

# View logs
tail -f storage/logs/laravel.log
```

### Database queue table missing
```bash
php artisan queue:table
php artisan migrate
```

### Wrong Mailtrap credentials
1. Login to Mailtrap
2. Go to project → Integrations → Laravel
3. Copy SMTP settings (not API keys)
4. Update `.env`
5. Restart queue worker

---

## 📝 Next Steps

### Add PDF Attachments
```php
// In StatementOfAccountMail.php
use Illuminate\Mail\Mailables\Attachment;

public function attachments(): array
{
    return [
        Attachment::fromPath(storage_path('soa.pdf')),
    ];
}
```

### Custom Delay Interval
Edit `StatementOfAccountController.php`:
```php
$delay += 10; // Change from 5 to 10 seconds
```

### Add Retry Logic
```php
// In config/queue.php
'failed' => [
    'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuid'),
],

// Run failed jobs:
php artisan queue:retry all
```

---

## 📚 Related Files

- **Complete Guide**: See `SOA_IMPLEMENTATION_GUIDE.md`
- **Config**: `config/mail.php`, `config/queue.php`
- **Database**: `database/migrations/`, `database/seeders/`
- **Routes**: `routes/web.php`

---

## ✨ Summary

You now have a fully functional SOA module with:
- ✅ Database models and migrations
- ✅ Email sending with Mailtrap
- ✅ Queue jobs with configurable delays
- ✅ Professional Vue.js UI
- ✅ Bulk operations
- ✅ Sample test data

**Everything is production-ready!**

Start with `.env` setup and you're good to go.
