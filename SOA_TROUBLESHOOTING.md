# SOA Module - Troubleshooting Guide

## Common Issues & Solutions

### ❌ Problem: "SMTP Error: Could not authenticate"

**Symptoms:**
- Queue worker shows authentication error
- Emails not sending to Mailtrap
- Error mentions username/password

**Solutions:**

1. **Verify Credentials**
   ```bash
   # Check .env file
   cat .env | grep MAIL_
   ```

2. **Get Fresh Mailtrap Credentials**
   - Go to mailtrap.io and log in
   - Click on your Project
   - Click on your Inbox (or create a new one)
   - Go to "Integrations" tab
   - Select "Laravel" 
   - Copy the EXACT credentials shown
   - Update .env with copied values

3. **Clear Cache**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

4. **Restart Queue Worker**
   ```bash
   # Kill old process (if running)
   Ctrl+C (in terminal)
   
   # Start fresh
   php artisan queue:listen --timeout=0
   ```

---

### ❌ Problem: "No jobs in queue" or "Jobs not processing"

**Symptoms:**
- Send button clicked but email never sent
- No entries in `jobs` table
- Queue worker shows "No jobs available"

**Solutions:**

1. **Check if Queue Table Exists**
   ```bash
   php artisan tinker
   >>> DB::table('jobs')->count()
   ```
   If error, run:
   ```bash
   php artisan queue:table
   php artisan migrate
   ```

2. **Verify Queue Connection in .env**
   ```env
   QUEUE_CONNECTION=database
   ```

3. **Ensure Queue Worker is Running**
   ```bash
   # In a separate terminal
   php artisan queue:listen --timeout=0
   
   # See the output - should show:
   # Processing: App\Jobs\SendStatementOfAccountJob
   # Processed: App\Jobs\SendStatementOfAccountJob
   ```

4. **Check Database**
   ```bash
   php artisan tinker
   >>> DB::table('jobs')->get();  # See pending jobs
   >>> DB::table('failed_jobs')->get();  # See failed ones
   ```

5. **Manually Dispatch Test Job**
   ```bash
   php artisan tinker
   >>> use App\Jobs\SendStatementOfAccountJob;
   >>> use App\Models\User;
   >>> $user = User::first();
   >>> SendStatementOfAccountJob::dispatch($user);
   ```

---

### ❌ Problem: "Table 'statement_of_accounts' doesn't exist"

**Symptoms:**
- Error when visiting `/soa` page
- Error about missing table in migrations
- Controller throws PDOException

**Solution:**

```bash
# Run migrations
php artisan migrate

# Verify tables created
php artisan tinker
>>> DB::table('statement_of_accounts')->count()
>>> DB::table('orders')->count()
```

---

### ❌ Problem: "No routes found" or 404 on `/soa`

**Symptoms:**
- Visiting `/soa` shows 404
- Routes not registered
- Route model binding error

**Solutions:**

1. **Check routes/web.php exists and has SOA routes**
   ```bash
   grep -n "soa" routes/web.php
   ```
   Should show:
   ```php
   Route::prefix('soa')->name('soa.')->group(function () {
       Route::get('/', [StatementOfAccountController::class, 'index'])->name('index');
       // ... other routes
   });
   ```

2. **Clear Route Cache**
   ```bash
   php artisan route:clear
   php artisan route:cache
   ```

3. **Verify Controller Exists**
   ```bash
   ls app/Http/Controllers/StatementOfAccountController.php
   ```

4. **Test Route**
   ```bash
   php artisan route:list | grep soa
   ```

---

### ❌ Problem: Bulk emails not sending with delay

**Symptoms:**
- All emails sent at once (not spaced 5 seconds apart)
- Jobs executed immediately
- Delay not working

**Solutions:**

1. **Check Jobs Table Structure**
   ```bash
   php artisan tinker
   >>> DB::table('jobs')->first();  # Should have 'available_at' column
   ```

2. **Verify Delay Logic in Controller**
   ```php
   // Should look like:
   $delay = 0;
   foreach ($userIds as $userId) {
       // ...
       ->delay(now()->addSeconds($delay));
       $delay += 5;
   }
   ```

3. **Check Queue Driver Configuration**
   ```env
   QUEUE_CONNECTION=database
   ```
   ❌ NOT: `sync` (synchronous - no delays)
   ❌ NOT: `redis` (unless Redis configured)

4. **Monitor Job Execution Times**
   ```bash
   php artisan tinker
   >>> DB::table('jobs')->get(['id', 'available_at', 'created_at'])
   
   # available_at should be different for each job
   # First: now()
   # Second: now() + 5 seconds
   # Third: now() + 10 seconds, etc.
   ```

---

### ❌ Problem: Emails not appearing in Mailtrap

**Symptoms:**
- Queue shows "Processed" successfully
- Email sent but not in Mailtrap
- Mailtrap inbox empty

**Solutions:**

1. **Check Which Mail Driver is Used**
   ```bash
   php artisan tinker
   >>> config('mail.mailer')
   ```
   Should output: `smtp` (not `log` or `array`)

2. **Check Mailtrap Project & Inbox**
   - Log into mailtrap.io
   - Verify you have an active project
   - Create inbox if missing: "Create Inbox" button
   - Copy credentials from that inbox's "Integrations" tab

3. **Test Connection**
   ```bash
   php artisan tinker
   >>> Mail::raw('Test', fn($msg) => $msg->to('test@example.com'));
   ```

4. **Check Mailtrap Dashboard**
   - Refresh the page (Ctrl+R)
   - Check different tabs (Inboxes, Integrations)
   - Look in "Testing" inbox (default)

---

### ❌ Problem: "Relation 'orders' not defined" or Relationship Error

**Symptoms:**
- Error in controller when accessing $soa->orders
- Relationship error in migrations
- Model relationship not found

**Solutions:**

1. **Verify Model Relationships**
   ```bash
   # Check StatementOfAccount model
   grep -A 5 "function orders" app/Models/StatementOfAccount.php
   
   # Should have:
   public function orders() {
       return $this->hasManyThrough(...);
   }
   ```

2. **Verify Order Model**
   ```bash
   # Check Order model has user relationship
   grep -A 3 "function user" app/Models/Order.php
   ```

3. **Verify User Model**
   ```bash
   # Check User model has orders relationship
   grep -A 3 "function orders" app/Models/User.php
   ```

4. **Check Foreign Keys**
   ```bash
   php artisan tinker
   >>> $user = User::with('orders')->first();
   >>> $user->orders;  # Should show orders
   ```

---

### ❌ Problem: Vue.js component not rendering

**Symptoms:**
- `/soa` shows blank page
- Console shows JavaScript errors
- "Cannot read property 'length' of undefined"

**Solutions:**

1. **Check Inertia is Installed**
   ```bash
   npm list @inertiajs/vue3
   composer show | grep inertia
   ```

2. **Verify Component Props**
   ```bash
   # Check controller returns correct data
   # In StatementOfAccountController::index()
   # Should return: Inertia::render('SOA/Index', [...])
   ```

3. **Check Component Path**
   - Vue component should be at: `resources/js/Pages/SOA/Index.vue`
   - Blade file should reference: `SOA/Index` (not `soa/index`)

4. **Rebuild Frontend**
   ```bash
   npm run build
   ```

5. **Clear All Cache**
   ```bash
   php artisan config:clear
   php artisan view:clear
   npm run build
   ```

---

### ❌ Problem: Database migrations fail or have errors

**Symptoms:**
- `php artisan migrate` shows errors
- "Column already exists"
- "Table already exists"

**Solutions:**

1. **Check Migration Status**
   ```bash
   php artisan migrate:status
   ```

2. **If Already Migrated**
   ```bash
   php artisan migrate:refresh --seed
   # WARNING: This DELETES all data and re-seeds
   ```

3. **If Partial Migration Failed**
   ```bash
   php artisan migrate:rollback --step=1
   php artisan migrate
   ```

4. **Fresh Setup (Development Only)**
   ```bash
   php artisan migrate:fresh --seed
   ```

---

### ❌ Problem: Mail Template not rendering correctly

**Symptoms:**
- Email content is blank
- Template variables ({{ $user }}) showing in email
- Email has wrong formatting

**Solutions:**

1. **Check Template Path**
   ```bash
   ls resources/views/emails/statement-of-account.blade.php
   ```

2. **Verify Template Syntax**
   - Should use `{{ }}` not `<%= %>`
   - Should use `@foreach` not `<?php foreach ?>`
   - Should use `x-mail::` components

3. **Test Template Rendering**
   ```bash
   php artisan tinker
   >>> view('emails.statement-of-account', [
        'user' => User::first(),
        'soa' => StatementOfAccount::first(),
        'orders' => [],
   ])->render();
   ```

4. **Check Component Availability**
   ```bash
   # x-mail:: components require Laravel >= 7
   # Check Laravel version:
   php artisan --version
   ```

---

### ❌ Problem: Permission or Access Denied

**Symptoms:**
- "Permission denied" when trying to save SOA
- Database insert fails
- Log file shows permission errors

**Solutions:**

1. **Check File Permissions**
   ```bash
   chmod -R 755 storage/
   chmod -R 755 bootstrap/cache/
   ```

2. **Check Database User Permissions**
   ```bash
   php artisan tinker
   >>> DB::statement("CREATE TABLE test (id INT)");
   >>> DB::statement("DROP TABLE test");
   ```

3. **Verify Queue Worker User**
   ```bash
   # Queue worker should run as same user as web server
   whoami  # Current user
   ```

---

## ✅ Health Check Procedure

Run this to diagnose most issues:

```bash
#!/bin/bash

echo "=== SOA Module Health Check ==="

echo "1. Checking migrations..."
php artisan migrate:status

echo "2. Checking database tables..."
php artisan tinker <<'EOF'
DB::table('statement_of_accounts')->count();
DB::table('orders')->count();
DB::table('users')->count();
EOF

echo "3. Checking routes..."
php artisan route:list | grep soa

echo "4. Checking mail configuration..."
php artisan config:cache
php artisan tinker <<'EOF'
config('mail.mailer');
config('mail.host');
EOF

echo "5. Checking queue..."
php artisan tinker <<'EOF'
DB::table('jobs')->count();
EOF

echo "6. Checking models..."
php artisan tinker <<'EOF'
User::first();
Order::first();
StatementOfAccount::first();
EOF

echo "=== Health Check Complete ==="
```

---

## 🆘 Still Having Issues?

1. **Check logs**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Enable debug mode**
   ```env
   APP_DEBUG=true
   ```

3. **Run Pail for real-time logs**
   ```bash
   php artisan pail
   ```

4. **Check Laravel Documentation**
   - Mail: https://laravel.com/docs/mail
   - Queues: https://laravel.com/docs/queues
   - Inertia: https://inertiajs.com

5. **Report Issue**
   - Include full error message
   - Include version: `php artisan --version`
   - Include `.env` settings (credentials removed!)
   - Include output of health check above

---

Last Updated: April 17, 2025
