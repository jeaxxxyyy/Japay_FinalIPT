# SOA Module Implementation - Complete Setup Guide

## Overview
The Statement of Account (SOA) generation module has been fully implemented with Mailtrap integration for email testing. This guide covers all components and how to use them.

## Configuration Setup

### 1. Environment Variables (.env)
The following Mailtrap credentials have been added to your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=54d4a67d21edb4
MAIL_PASSWORD=f83069262fbf75
MAIL_FROM_ADDRESS="noreply@cosmetic.local"
MAIL_FROM_NAME="Cosmetic Store"
```

**Important**: These are test credentials from Mailtrap's sandbox environment. All emails sent will be captured in Mailtrap's inbox without being delivered to actual recipients.

## Implementation Components

### 1. Mail Class: `StatementOfAccountMail`
**Location**: `app/Mail/StatementOfAccountMail.php`

- Generates the email message with SOA details
- Includes user information, orders, and total amount
- Uses the Blade template: `emails.statement-of-account`
- Implements Laravel's `Mailable` interface with queue support

### 2. Job Class: `SendStatementOfAccountJob`
**Location**: `app/Jobs/SendStatementOfAccountJob.php`

- Handles the actual sending of SOA emails asynchronously
- Implements `ShouldQueue` interface for queue processing
- Marks SOA as sent after successful email delivery
- Includes error handling and logging for failed attempts
- Integrates with `StatementOfAccountMail` class

**Key Features**:
- Queue support (via `ShouldQueue`)
- Serializable models (via `SerializesModels`)
- Error logging on failure
- Updates SOA status to 'sent' with timestamp

### 3. Email Template: `resources/views/emails/statement-of-account.blade.php`

A fully styled HTML email template that includes:
- Professional header with gradient background
- Customer information section
- Transaction table with order details
- Total amount due calculation
- Status badges for order completion
- Responsive design for all devices
- Footer with company information

**Features**:
- Inline CSS styling for email compatibility
- Responsive layout that works on all email clients
- Clear visual hierarchy
- Professional color scheme (purple gradient)
- Mobile-friendly design

### 4. Controller: `StatementOfAccountController`
**Location**: `app/Http/Controllers/StatementOfAccountController.php`

#### Methods:

##### `index()`
- Displays the SOA listing page (Inertia response)
- Filters orders by current billing period
- Auto-generates SOA records for users with orders
- Provides user selection interface for bulk sending

**Returned Data**:
```php
[
    'users' => [
        'id', 'name', 'email', 'orders' => [...],
        'total_amount', 'soa_id', 'soa_status', 'soa_sent_at'
    ],
    'billingPeriod' => 'April 2026'
]
```

##### `show(StatementOfAccount $soa)`
- Shows detailed preview of a single SOA
- Displays customer info and associated orders
- Provides "Send Email" button for single dispatch

**Returned Data**:
```php
[
    'soa' => [...],
    'orders' => [...],
]
```

##### `send(StatementOfAccount $soa)`
- Sends a single SOA email immediately
- Checks if already sent to prevent duplicates
- Dispatches `SendStatementOfAccountJob` without delay
- Returns success/error message via flash

##### `sendBulk()`
- Sends multiple SOAs with **5-second delays** between each
- Accepts array of user IDs and billing period
- **IMPORTANT**: Uses `$delay` variable that increments by 5 seconds per email

**Key Implementation**:
```php
$delay = 0;
foreach ($userIds as $userId) {
    // ... fetch user and SOA ...
    SendStatementOfAccountJob::dispatch($user, $soa)
        ->delay(now()->addSeconds($delay));
    $delay += 5;  // Add 5 second delay between emails
}
```

## Routes

All SOA routes are prefixed with `/soa`:

```php
GET    /soa                    // List all SOAs (index)
GET    /soa/{soa}             // View SOA details (show)
POST   /soa/{soa}/send        // Send single SOA (send)
POST   /soa/bulk/send         // Send bulk SOAs (sendBulk)
```

## Frontend Components

### 1. SOA/Index.vue
**Location**: `resources/js/Pages/SOA/Index.vue`

- Displays list of customers with orders
- Checkbox selection for bulk operations
- Shows SOA status (Draft/Sent)
- Action buttons for viewing details and sending
- Preview modal for customer details
- Bulk send with visual feedback

**Features**:
- Real-time checkbox selection
- Flash message display (success/error)
- Modal preview of customer details
- Responsive table layout
- Bulk action capability with count display

### 2. SOA/Show.vue
**Location**: `resources/js/Pages/SOA/Show.vue`

- Full-page SOA document display
- Professional document styling
- Summary section with calculations
- Send email button with confirmation
- Back navigation to list

**Features**:
- Professional document layout
- Order detail table with amounts
- Customer information display
- Send confirmation dialog
- Status display

## Models

### StatementOfAccount
**Location**: `app/Models/StatementOfAccount.php`

**Attributes**:
- `user_id` - Foreign key to User
- `billing_period` - String (e.g., "April 2026")
- `total_amount` - Decimal with 2 places
- `sent_at` - Nullable timestamp
- `status` - String (draft/sent)

**Methods**:
- `user()` - BelongsTo User
- `orders()` - HasManyThrough relationship
- `scopeForPeriod($period)` - Filter by billing period
- `scopeUnsent()` - Get unsent SOAs
- `markAsSent()` - Update status and sent_at

### User
**Location**: `app/Models/User.php`

**Related Methods**:
- `orders()` - HasMany orders
- `statementsOfAccount()` - HasMany SOAs

### Order
**Location**: `app/Models/Order.php`

**Attributes**:
- `user_id` - Foreign key to User
- `order_number` - String
- `product_name` - String
- `amount` - Decimal with 2 places
- `status` - String
- `ordered_at` - Timestamp

## Queue Configuration

The SOA job uses the queue system configured in your `.env`:

```env
QUEUE_CONNECTION=database
```

This means jobs are stored in the database table. To process queued jobs:

```bash
php artisan queue:work
```

Or to process a single job:

```bash
php artisan queue:work --once
```

## Testing with Mailtrap

### Step 1: Create Accounts
Create test users and orders in your database:

```bash
php artisan tinker
```

```php
$user = User::create([
    'name' => 'Test Customer',
    'email' => 'test@example.com',
    'password' => Hash::make('password')
]);

Order::create([
    'user_id' => $user->id,
    'order_number' => 'ORD-001',
    'product_name' => 'Product A',
    'amount' => 999.99,
    'status' => 'completed',
    'ordered_at' => now()
]);
```

### Step 2: Generate SOA
Navigate to `/soa` and the SOA records will auto-generate for users with orders.

### Step 3: Send SOA
1. **Single Send**: Click the envelope button next to a customer
2. **Bulk Send**: Select customers, adjust billing period, click "Send Bulk SOA"

### Step 4: Check Mailtrap
- Go to: https://mailtrap.io/inbox
- Log in with your Mailtrap account
- Check the inbox for received emails
- Verify all email details and rendering

## Bulk Send Example

Sending to 3 users will result in:
- User 1 email: Sent immediately (0 second delay)
- User 2 email: Sent after 5 seconds
- User 3 email: Sent after 10 seconds

This prevents overwhelming the email server and respects rate limits.

## Database Migrations

Ensure these tables exist:
- `users` - Customer records
- `orders` - Order details
- `statement_of_accounts` - SOA records
- `jobs` - Queue job table (for database queue driver)

## Email Customization

To customize the email template:

1. Edit: `resources/views/emails/statement-of-account.blade.php`
2. Available variables:
   - `$user` - User model
   - `$soa` - StatementOfAccount model
   - `$orders` - Collection of Order models

3. To change the sender name/address, update `.env`:
   ```env
   MAIL_FROM_ADDRESS="your-email@domain.com"
   MAIL_FROM_NAME="Your Company Name"
   ```

## Common Issues & Troubleshooting

### Emails not sending
- Check if `QUEUE_CONNECTION` is set correctly
- Run `php artisan queue:work` to process pending jobs
- Check logs in `storage/logs/`

### Mailtrap credentials not working
- Verify credentials in `.env` match your Mailtrap inbox settings
- Go to https://mailtrap.io/settings and regenerate if needed
- Ensure `MAIL_MAILER=smtp` is set

### Email template not displaying correctly
- Check if Blade syntax is correct in email template
- Verify CSS is inline (not external stylesheets)
- Test in different email clients

### SOA status not updating
- Ensure `StatementOfAccount::markAsSent()` is being called
- Check if queue worker is running: `php artisan queue:work`
- Verify database connection in `.env`

## API Response Examples

### Index Response
```json
{
  "users": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "orders": [
        {
          "id": 1,
          "order_number": "ORD-001",
          "product_name": "Product A",
          "amount": 999.99,
          "status": "completed",
          "ordered_at": "2026-04-15"
        }
      ],
      "total_amount": 999.99,
      "soa_id": 1,
      "soa_status": "draft",
      "soa_sent_at": null
    }
  ],
  "billingPeriod": "April 2026"
}
```

## Performance Notes

- Bulk sending with 5-second delays prevents database locks
- Queue system ensures non-blocking email sending
- Email template is optimized for all clients
- Database queries use eager loading to prevent N+1 problems

## Security Considerations

- CSRF protection on all POST routes
- Soft delete for order history
- Email address never logged in plaintext
- Queue jobs serialize sensitive data safely
- Mailtrap sandbox prevents actual email delivery

---

**Implementation Date**: April 18, 2026
**Status**: ✅ Complete and Ready for Testing
