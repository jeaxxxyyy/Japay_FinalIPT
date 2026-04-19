# SOA (Statement of Account) Module - Implementation Guide

## Overview
This module implements a Statement of Account (SOA) generation system for the Glamour cosmetics management platform using Laravel, Inertia.js, and Vue.js. It includes email functionality with Mailtrap integration and queued job processing with 5-second delays.

## Features Implemented

### 1. **Models** 
- **StatementOfAccount**: Manages SOA records with billing periods, amounts, and send status
- **Order**: Tracks customer orders linked to users
- **User**: Enhanced with relationships to orders and statements of account

### 2. **Email System**
- **StatementOfAccountMail**: Mail class that renders SOA emails
- **statement-of-account.blade.php**: Email template with order details
- Mailtrap integration for email testing

### 3. **Jobs**
- **SendStatementOfAccountJob**: Queued job that sends SOA emails
- Supports 5-second delays between bulk email sends
- Automatic marking of SOA as "sent" upon completion
- Error handling and logging

### 4. **Controllers**
- **StatementOfAccountController**: Handles SOA operations
  - List SOA with filtering
  - Send single SOA email
  - Bulk send with configurable delays
  - Preview SOA details

### 5. **Frontend Components**
- **SOA Index Page**: List all customers with checkbox selection for bulk operations
- **SOA Show Page**: Detailed SOA preview with order breakdown
- **AppLayout**: Reusable sidebar layout for navigation

### 6. **Routes**
```php
GET    /soa              - List all SOAs
GET    /soa/{soa}        - Show SOA details
POST   /soa/{soa}/send   - Send single SOA
POST   /soa/bulk/send    - Send bulk SOAs with delays
```

## Setup Instructions

### Step 1: Install Dependencies
```bash
composer install
npm install
```

### Step 2: Configure Environment Variables

Edit your `.env` file and add Mailtrap credentials:

```env
# Mailtrap Configuration
MAIL_MAILER=smtp
MAIL_HOST=live.smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@glamour.com"
MAIL_FROM_NAME="Glamour Cosmetics"

# Queue Configuration
QUEUE_CONNECTION=database
```

### Step 3: Get Mailtrap Credentials

1. Visit [Mailtrap.io](https://mailtrap.io)
2. Create a free account
3. Create a new project (e.g., "Glamour Cosmetics")
4. Go to the **Integrations** → **Laravel** tab
5. Copy the SMTP credentials shown in the integration guide
6. Update your `.env` file with these credentials

### Step 4: Run Migrations
```bash
php artisan migrate
```

This creates:
- `orders` table
- `statement_of_accounts` table

### Step 5: Seed Sample Data (Optional)

Create a seeder to populate test data:
```bash
php artisan make:seeder OrderSeeder
```

Add sample orders to test the SOA generation.

### Step 6: Setup Queue Worker

The module uses database queues. Start the queue worker:

```bash
php artisan queue:listen --timeout=0
```

Or in development with Pail logging:
```bash
php artisan queue:listen --timeout=0 --tries=1
```

### Step 7: Run Development Server

```bash
npm run dev
php artisan serve
```

Or use the provided dev script:
```bash
composer run dev
```

## Usage

### Viewing SOAs
1. Navigate to `/soa`
2. All customers with orders in the current billing period are listed
3. Click the eye icon (👁) to preview the detailed SOA

### Sending Individual SOA
1. In the SOA list, click the envelope icon (✉) next to a customer
2. The email is queued and will be sent immediately
3. Status updates to "sent" upon completion

### Sending Bulk SOAs
1. Check the checkboxes for customers you want to send to
2. The "Send Bulk SOA" button shows the count
3. Click "Send Bulk SOA"
4. Each email is dispatched with a 5-second delay
5. All emails are queued in the database and processed by the queue worker

### Mailtrap Testing
1. All emails are sent to Mailtrap's sandbox
2. View sent emails in Mailtrap dashboard → Project → **Inboxes** → **Testing**
3. You can inspect email content, headers, and attachments

## Database Schema

### statement_of_accounts table
```sql
- id (primary key)
- user_id (foreign key)
- billing_period (string)
- total_amount (decimal)
- sent_at (timestamp, nullable)
- status (string: draft, sent)
- created_at, updated_at
```

### orders table
```sql
- id (primary key)
- user_id (foreign key)
- order_number (string, unique)
- product_name (string)
- amount (decimal)
- status (string: pending, completed, processing)
- ordered_at (timestamp, nullable)
- created_at, updated_at
```

## Bulk Send Logic

When sending bulk SOAs:
1. Each selected customer is processed sequentially
2. A job is dispatched with an increasing delay: 0s, 5s, 10s, 15s, etc.
3. The formula: `delay = (index * 5) seconds`
4. Jobs are stored in the `jobs` table with their execution time
5. Queue worker picks them up and executes at the scheduled time

Example:
```php
// Customer 1: immediate
SendStatementOfAccountJob::dispatch($user1, $soa1)->delay(now()->addSeconds(0));

// Customer 2: 5 seconds later
SendStatementOfAccountJob::dispatch($user2, $soa2)->delay(now()->addSeconds(5));

// Customer 3: 10 seconds later
SendStatementOfAccountJob::dispatch($user3, $soa3)->delay(now()->addSeconds(10));
```

## Email Template

The email template includes:
- Customer greeting
- Billing period
- Detailed order table with:
  - Order ID
  - Product name
  - Amount
  - Status
  - Date
- Total amount due
- Call-to-action button
- Professional signature

## Error Handling

- Failed jobs are logged with user ID, SOA ID, and exception message
- Queue worker retry settings can be configured
- Check logs at `storage/logs/laravel.log`

## File Structure

```
app/
├── Http/Controllers/
│   └── StatementOfAccountController.php
├── Jobs/
│   └── SendStatementOfAccountJob.php
├── Mail/
│   └── StatementOfAccountMail.php
├── Models/
│   ├── StatementOfAccount.php
│   ├── Order.php
│   └── User.php

resources/
├── js/
│   ├── Pages/SOA/
│   │   ├── Index.vue
│   │   └── Show.vue
│   └── Layouts/
│       └── AppLayout.vue
└── views/
    └── emails/
        └── statement-of-account.blade.php

database/
├── migrations/
│   ├── *_create_statement_of_accounts_table.php
│   └── *_create_orders_table.php
└── factories/ (optional)
    └── OrderFactory.php

routes/
└── web.php
```

## Testing with Mailtrap

### View Inbox
1. Log into Mailtrap
2. Navigate to your project
3. Click "Inboxes" → "Testing"
4. You'll see all emails sent from your application
5. Click any email to view details (content, headers, etc.)

### Tips
- Use the **spam check** feature to verify email quality
- Check **HTML rendering** to see how emails look in different clients
- Download emails as **.eml** files for archiving

## Troubleshooting

### Emails not sending
1. Verify Mailtrap credentials in `.env`
2. Check queue worker is running: `php artisan queue:work` or `php artisan queue:listen`
3. Check `jobs` table for queued jobs
4. Check `failed_jobs` table for failed attempts
5. View logs: `tail -f storage/logs/laravel.log`

### Queue worker not processing
```bash
# Check if worker is running
php artisan queue:listen

# Clear failed jobs
php artisan queue:flush

# Retry failed jobs
php artisan queue:retry all
```

### Database queue not working
Ensure you have the required tables:
```bash
php artisan queue:table
php artisan migrate
```

## Configuration Files

### config/mail.php
Default mailer is set to `log`. Update the `default` key:
```php
'default' => env('MAIL_MAILER', 'smtp'),
```

### config/queue.php
Default connection should be `database`:
```php
'default' => env('QUEUE_CONNECTION', 'database'),
```

## Advanced Features

### Custom Delay Intervals
Modify `sendBulk()` in the controller:
```php
$delay = 0;
foreach ($userIds as $userId) {
    // ...
    SendStatementOfAccountJob::dispatch($user, $soa)
        ->delay(now()->addSeconds($delay));
    
    $delay += 10; // Change to 10 seconds instead of 5
}
```

### Custom Billing Periods
Filter orders by date range in the controller:
```php
$query->whereBetween('created_at', [
    now()->startOfMonth(),
    now()->endOfMonth()
]);
```

### Add PDF Attachments
In `StatementOfAccountMail`, generate PDF:
```php
public function attachments(): array
{
    return [
        Attachment::fromPath(storage_path('soa-' . $this->soa->id . '.pdf'))
            ->as('Statement_of_Account.pdf'),
    ];
}
```

## Support

For issues with:
- **Mailtrap**: Visit [Mailtrap Support](https://support.mailtrap.io)
- **Laravel**: Check [Laravel Documentation](https://laravel.com/docs)
- **Inertia.js**: Check [Inertia.js Documentation](https://inertiajs.com)

---

**Last Updated**: April 17, 2025  
**Version**: 1.0.0
