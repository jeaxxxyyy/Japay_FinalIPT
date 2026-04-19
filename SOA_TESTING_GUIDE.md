# SOA Testing & Quick Start Guide

## ✅ Setup Checklist

Before testing the SOA module, verify the following:

### 1. Environment Configuration
- [ ] `.env` file has Mailtrap credentials
  - [ ] `MAIL_MAILER=smtp`
  - [ ] `MAIL_HOST=sandbox.smtp.mailtrap.io`
  - [ ] `MAIL_PORT=2525`
  - [ ] `MAIL_USERNAME=54d4a67d21edb4`
  - [ ] `MAIL_PASSWORD=f83069262fbf75`

### 2. Database Setup
- [ ] Migrate database: `php artisan migrate`
- [ ] Create test users and orders
- [ ] Verify `statement_of_accounts` table exists

### 3. Services Started
- [ ] Laravel dev server running
- [ ] Queue worker running: `php artisan queue:work`

### 4. Mailtrap Account
- [ ] Log in to https://mailtrap.io
- [ ] Verify inbox is accessible
- [ ] Check credentials match `.env`

## 📋 Quick Start Guide

### Step 1: Create Test Data

Open Laravel Tinker:
```bash
php artisan tinker
```

Create test users with orders:

```php
use App\Models\User, App\Models\Order;
use Illuminate\Support\Facades\Hash;

// Create User 1
$user1 = User::create([
    'name' => 'John Doe',
    'email' => 'john.doe@example.com',
    'password' => Hash::make('password123')
]);

// Create orders for User 1
Order::create([
    'user_id' => $user1->id,
    'order_number' => 'ORD-001',
    'product_name' => 'Lipstick - Red',
    'amount' => 850.00,
    'status' => 'completed',
    'ordered_at' => now()
]);

Order::create([
    'user_id' => $user1->id,
    'order_number' => 'ORD-002',
    'product_name' => 'Foundation - Shade 3',
    'amount' => 1200.00,
    'status' => 'completed',
    'ordered_at' => now()
]);

// Create User 2
$user2 = User::create([
    'name' => 'Jane Smith',
    'email' => 'jane.smith@example.com',
    'password' => Hash::make('password123')
]);

// Create orders for User 2
Order::create([
    'user_id' => $user2->id,
    'order_number' => 'ORD-003',
    'product_name' => 'Mascara - Black',
    'amount' => 650.00,
    'status' => 'completed',
    'ordered_at' => now()
]);

// Create User 3
$user3 = User::create([
    'name' => 'Alice Johnson',
    'email' => 'alice.johnson@example.com',
    'password' => Hash::make('password123')
]);

Order::create([
    'user_id' => $user3->id,
    'order_number' => 'ORD-004',
    'product_name' => 'Eyeshadow Palette',
    'amount' => 2500.00,
    'status' => 'completed',
    'ordered_at' => now()
]);

exit
```

### Step 2: Start Required Services

In separate terminal windows:

**Terminal 1 - Laravel Dev Server**:
```bash
php artisan serve
```

**Terminal 2 - Queue Worker**:
```bash
php artisan queue:work
```

### Step 3: Navigate to SOA Module

1. Open browser: `http://localhost:8000/soa`
2. You should see a table with 3 customers (John, Jane, Alice)
3. Each has a status showing "Draft" or pending SOA

### Step 4: Test Single Send

1. Click the **envelope icon (✉)** next to a customer
2. The system dispatches a job to send the email
3. Watch the queue worker terminal for processing
4. Check Mailtrap inbox after ~1-2 seconds

**Expected Output in Queue Worker**:
```
Processing: App\Jobs\SendStatementOfAccountJob
Processed:  App\Jobs\SendStatementOfAccountJob
```

### Step 5: Test Bulk Send with 5-Second Delays

1. Back at `/soa` page
2. **Check the checkboxes** for all 3 customers
3. Notice the button updates to show: **"Send Bulk SOA (3)"**
4. Click the "Send Bulk SOA" button
5. A success message appears: "Queued 3 SOA emails with 5-second intervals."

**Timeline of Email Sending**:
- **0 seconds**: User 1 email queued
- **5 seconds**: User 2 email queued
- **10 seconds**: User 3 email queued

### Step 6: Verify in Mailtrap

1. Go to https://mailtrap.io
2. Click on your inbox
3. You should see 3 new emails from `noreply@cosmetic.local`
4. Subject: "Statement of Account - April 2026"
5. Click each to verify:
   - HTML rendering looks correct
   - Customer name matches
   - Order details are visible
   - Total amount is calculated correctly

## 🧪 Test Scenarios

### Scenario 1: Single Email
**Goal**: Send SOA to one customer

**Steps**:
1. Navigate to `/soa`
2. Click envelope icon on John Doe
3. Confirm success message
4. Check Mailtrap

**Expected**: 1 email in Mailtrap with John's details

---

### Scenario 2: Bulk Send with Delays
**Goal**: Verify 5-second delay between emails

**Steps**:
1. Navigate to `/soa`
2. Select all 3 customers
3. Click "Send Bulk SOA (3)"
4. Note the time in browser console
5. Open Mailtrap in new tab
6. Refresh Mailtrap every 5 seconds
7. Count arrival time of emails

**Expected**: 
- Email 1 arrives at 0s
- Email 2 arrives at ~5s
- Email 3 arrives at ~10s

---

### Scenario 3: Email Verification
**Goal**: Verify email content and styling

**Steps**:
1. Click on a received email in Mailtrap
2. Check "Preview" tab for HTML rendering
3. Check "Raw" tab for full email source
4. Check "Header" tab for SMTP details

**Expected Details**:
- From: `noreply@cosmetic.local` (Cosmetic Store)
- To: Customer email
- Subject: "Statement of Account - April 2026"
- Content: Professional HTML with purple gradient header
- Orders: All orders listed with amounts
- Total: Correctly summed

---

### Scenario 4: Duplicate Prevention
**Goal**: Ensure SOA isn't sent twice

**Steps**:
1. Send SOA to a customer
2. Try sending the same SOA again
3. Observe system behavior

**Expected**: 
- Status shows "sent"
- Second send button is disabled
- Message: "This SOA has already been sent"

---

### Scenario 5: Different Billing Periods
**Goal**: Create SOAs for different months

**Steps**:
1. In Tinker, create orders with different `ordered_at` dates
2. Navigate to `/soa` with `?period=March%202026`
3. Create SOAs for March

**Expected**: 
- Different SOA records for different months
- Can send independently

## 🔧 Queue Worker Commands

### Check Queue Status
```bash
php artisan queue:failed
```

### Retry Failed Jobs
```bash
php artisan queue:retry all
```

### Clear All Jobs
```bash
php artisan queue:flush
```

### Process Single Job Only
```bash
php artisan queue:work --once
```

### Process with Verbose Output
```bash
php artisan queue:work -v
```

## 📊 Database Queries

Check created SOAs:
```php
php artisan tinker
DB::table('statement_of_accounts')->get();
```

Check sent status:
```php
use App\Models\StatementOfAccount;
StatementOfAccount::where('status', 'sent')->get();
```

Check pending emails:
```php
use App\Models\Job;
DB::table('jobs')->get();
```

## 🐛 Troubleshooting

### Problem: Emails not appearing in Mailtrap

**Solutions**:
1. Check `.env` credentials are correct
2. Verify queue worker is running: `php artisan queue:work`
3. Check Laravel logs: `tail -f storage/logs/laravel.log`
4. Test mail config: `php artisan tinker`
   ```php
   Mail::raw('Test email', function($message) {
       $message->to('test@example.com');
   });
   ```

### Problem: Queue jobs stuck

**Solutions**:
1. Kill queue worker: `Ctrl+C`
2. Clear failed jobs: `php artisan queue:flush`
3. Restart: `php artisan queue:work`

### Problem: SOA status not updating

**Solutions**:
1. Verify `MarkAsSent()` method in model
2. Check if job `failed()` method is being called
3. Review job error logs
4. Manually update: 
   ```php
   StatementOfAccount::find(1)->markAsSent();
   ```

### Problem: Email template not rendering

**Solutions**:
1. Verify template file exists at: `resources/views/emails/statement-of-account.blade.php`
2. Check Blade syntax for errors
3. Test locally: 
   ```php
   view('emails.statement-of-account', [
       'user' => User::first(),
       'soa' => StatementOfAccount::first(),
       'orders' => []
   ]);
   ```

## 📱 Browser DevTools

Check network requests:
1. F12 → Network tab
2. Send an SOA
3. Verify POST request to `/soa/bulk/send` or `/soa/{id}/send`
4. Check response code: should be 302 (redirect) on success

Check local storage:
1. F12 → Application tab
2. View cookies and session data
3. CSRF token should be present

## ✨ Frontend Testing

### Test Checkboxes
- [ ] Individual checkbox selection works
- [ ] "Select All" checkbox selects all customers
- [ ] Deselecting one unchecks "Select All"
- [ ] Button count updates correctly

### Test Modal Preview
- [ ] Click eye icon to open preview
- [ ] Customer details display correctly
- [ ] Orders table shows all items
- [ ] Modal closes with X button

### Test Messages
- [ ] Success messages display after sending
- [ ] Error messages appear on failure
- [ ] Messages auto-clear on page reload

## 📧 Email Client Testing

After verifying in Mailtrap, test in different email clients:

- [ ] Gmail
- [ ] Outlook
- [ ] Apple Mail
- [ ] Thunderbird

**What to check**:
- Logo and header display correctly
- Table layout is not broken
- Colors are accurate
- Links work properly
- Text is readable

## 🚀 Production Deployment

Before going to production:

1. Update Mailtrap credentials to live SMTP server
2. Update `MAIL_FROM_ADDRESS` to real domain
3. Test with real customer emails
4. Verify template in production email clients
5. Set up cron job for queue worker:
   ```bash
   * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
   ```
6. Monitor email delivery rates
7. Set up error notifications

---

**Last Updated**: April 18, 2026
**Status**: ✅ Ready for Testing
