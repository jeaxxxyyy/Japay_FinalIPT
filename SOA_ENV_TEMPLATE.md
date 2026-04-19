# ============================================================
# SOA Module Environment Configuration Template
# ============================================================
# Copy the MAIL_* settings to your .env file after getting
# credentials from Mailtrap (https://mailtrap.io)
# ============================================================

# MAIL CONFIGURATION (Add to your existing .env)
# ============================================================

# Option 1: For Testing with Mailtrap
MAIL_MAILER=smtp
MAIL_HOST=live.smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your_mailtrap_username_here
MAIL_PASSWORD=your_mailtrap_password_here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@glamour.com"
MAIL_FROM_NAME="Glamour Cosmetics"

# Option 2: For Local Testing (Log Driver)
# MAIL_MAILER=log
# All emails will be logged to storage/logs/laravel.log

# Option 3: For Gmail (if you have a Gmail account)
# MAIL_MAILER=smtp
# MAIL_HOST=smtp.gmail.com
# MAIL_PORT=587
# MAIL_USERNAME=your_email@gmail.com
# MAIL_PASSWORD=your_app_password_here
# MAIL_ENCRYPTION=tls
# MAIL_FROM_ADDRESS="your_email@gmail.com"
# MAIL_FROM_NAME="Glamour Cosmetics"

# ============================================================
# QUEUE CONFIGURATION (For Job Processing with Delays)
# ============================================================

# Use database queue driver for scheduling delays
QUEUE_CONNECTION=database

# If you want to use Redis instead (optional, requires Redis)
# QUEUE_CONNECTION=redis
# REDIS_HOST=127.0.0.1
# REDIS_PASSWORD=null
# REDIS_PORT=6379

# ============================================================
# OTHER REQUIRED SETTINGS (if not already in your .env)
# ============================================================

# Database
DB_CONNECTION=sqlite
# or
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=glamour_cosmetics
# DB_USERNAME=root
# DB_PASSWORD=

# Session
SESSION_DRIVER=database
SESSION_LIFETIME=120

# Cache
CACHE_STORE=database

# ============================================================
# HOW TO GET MAILTRAP CREDENTIALS
# ============================================================
# 1. Go to https://mailtrap.io
# 2. Create a FREE account
# 3. Click "Create Project" or use existing one
# 4. Create an "Inbox" (or use default testing inbox)
# 5. Click on the inbox
# 6. Go to "Integrations" → "Laravel" tab
# 7. Copy the following 4 values:
#    - MAIL_HOST
#    - MAIL_PORT
#    - MAIL_USERNAME
#    - MAIL_PASSWORD
# 8. Paste into this file
# 9. Your emails are now delivered to Mailtrap sandbox
#    View them at: Mailtrap → Project → Inboxes → Testing

# ============================================================
# VERIFYING THE SETUP
# ============================================================
# After updating .env:
#
# 1. Test mail config:
#    php artisan config:clear
#    php artisan tinker
#    >>> Mail::raw('Test email', function($msg) { 
#        $msg->to('test@example.com'); 
#    });
#
# 2. Check Mailtrap inbox (should see test email)
#
# 3. Test SOA functionality:
#    - Visit http://localhost:8000/soa
#    - Select a customer
#    - Click "Send Bulk SOA" or individual send button
#    - Check Mailtrap inbox for SOA email

# ============================================================
# PRODUCTION NOTES
# ============================================================
# - NEVER commit credentials to git
# - Use .env.local or .env.production for production values
# - For production, use a proper email service:
#   * Mailgun (free tier available)
#   * SendGrid (free tier available)
#   * Amazon SES
#   * Postmark
#   * Or your own mail server (advanced)
# - Keep QUEUE_CONNECTION=database for simple setups
# - For high volume, use Redis or AWS SQS
# - Monitor queue performance with:
#   php artisan queue:listen --timeout=0 --tries=3
