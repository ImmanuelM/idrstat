# PHP Contact Form Setup Guide for GoDaddy

## Overview
The contact form now uses PHP with GoDaddy's built-in SMTP server to send emails directly from your website.

---

## Files Created
1. **send_contact.php** - PHP script that processes the form and sends emails
2. **contact.html** - Updated with JavaScript to submit form via AJAX

---

## Configuration Steps

### Step 1: Update Email Address in PHP File

Edit `send_contact.php` and update **Line 9**:

```php
$to_email = "your-email@yourdomain.com"; // REPLACE with your actual email
```

**Important:** Use an email address from YOUR domain for best deliverability:
- ✅ Good: `info@yourdomain.com` or `imanohar@yourdomain.com`
- ❌ Avoid: `gmail.com`, `yahoo.com`, etc. (may be rejected by GoDaddy)

### Step 2: Create Email Address in GoDaddy (if needed)

1. Go to GoDaddy Dashboard → **Email & Office**
2. Click **Create Email Address**
3. Create an email like: `info@yourdomain.com` or `contact@yourdomain.com`
4. Use this email in the PHP file

### Step 3: Upload Files to GoDaddy

Upload these files to your `public_html` directory:
- `send_contact.php`
- `contact.html` (updated version)

### Step 4: Set File Permissions

In GoDaddy File Manager or via FTP:
- `send_contact.php` → Set to `644`
- Make sure PHP is enabled (GoDaddy has it by default)

---

## How It Works

### User Fills Out Form:
1. User enters: Name, Email, Organization, Subject, Timeline, Message
2. Clicks "Send Message"
3. Button changes to "Sending..." and is disabled

### Form Submission (AJAX):
1. JavaScript sends form data to `send_contact.php`
2. No page reload - modern user experience

### PHP Processing:
1. Validates all inputs (required fields, email format)
2. Sanitizes data to prevent injection attacks
3. Formats email with all form details
4. Uses GoDaddy's `mail()` function (automatically uses their SMTP)
5. Returns JSON response (success or error)

### Email Sent:
- **To:** Your configured email address
- **From:** Your domain email (e.g., info@yourdomain.com)
- **Reply-To:** Visitor's email (so you can reply directly)
- **Subject:** "Contact Form: [Subject Type] - From [Name]"
- **Body:** All form fields formatted nicely

---

## GoDaddy SMTP Details

GoDaddy's PHP `mail()` function automatically uses their SMTP server:
- **SMTP Server:** relay-hosting.secureserver.net (handled automatically)
- **Port:** 25 or 587 (handled automatically)
- **No authentication needed** when using PHP `mail()` on GoDaddy hosting

The script is already configured to work with GoDaddy's email system.

---

## Testing

### Local Testing (Won't Work):
- The PHP file won't send emails on localhost (no SMTP server)
- You can test the form submission but emails won't actually send

### Live Testing on GoDaddy:
1. Upload files to GoDaddy
2. Visit: `https://yourdomain.com/contact.html`
3. Fill out and submit the form
4. Check your inbox for the email
5. Check spam folder if not in inbox

---

## Email Deliverability Tips

### To Ensure Emails Reach Your Inbox:

1. **Use Domain Email:**
   - From address MUST be from your domain (e.g., info@yourdomain.com)
   - This prevents emails from being marked as spam

2. **SPF Record (Optional but Recommended):**
   - In GoDaddy DNS settings, add SPF record:
   ```
   Type: TXT
   Name: @
   Value: v=spf1 include:secureserver.net ~all
   ```

3. **Check Spam Folder:**
   - First few emails might go to spam
   - Mark as "Not Spam" to train your email filter

4. **Reply-To Header:**
   - The script sets Reply-To to the visitor's email
   - When you hit "Reply" in your inbox, it goes directly to them

---

## Security Features Included

✅ **Input Validation:**
- Required fields checked
- Email format validated
- Empty submissions rejected

✅ **Input Sanitization:**
- HTML special characters encoded
- Slashes stripped
- Whitespace trimmed
- Prevents XSS and injection attacks

✅ **Rate Limiting Protection:**
- Consider adding CAPTCHA (Google reCAPTCHA) for extra protection
- Or implement session-based rate limiting

✅ **Direct Access Prevention:**
- PHP file redirects if accessed directly (not via POST)

---

## Troubleshooting

### Problem: Emails Not Arriving

**Check 1: Email Configuration**
```php
// In send_contact.php, verify:
$to_email = "info@yourdomain.com"; // Must be YOUR domain
```

**Check 2: PHP Errors**
- Enable error display temporarily in send_contact.php:
```php
// Add at top of file for debugging:
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

**Check 3: GoDaddy Email Limits**
- GoDaddy limits: 250 emails per day on shared hosting
- Check your hosting plan limits

**Check 4: Spam Folder**
- Check both inbox and spam folder
- Add your domain to safe senders list

### Problem: Form Submission Errors

**Check Browser Console:**
1. Open Developer Tools (F12)
2. Go to Console tab
3. Submit form and look for errors

**Check Network Tab:**
1. Open Developer Tools → Network tab
2. Submit form
3. Look for `send_contact.php` request
4. Check response status and content

### Problem: 500 Internal Server Error

**Common Causes:**
- Wrong file permissions (should be 644)
- PHP syntax error (check error logs in cPanel)
- Missing PHP configuration on GoDaddy

**Solution:**
- Check cPanel Error Logs
- Verify PHP version (PHP 7.4+ recommended)

---

## Advanced: Add Google reCAPTCHA (Optional)

To prevent spam submissions:

1. Get reCAPTCHA keys from: https://www.google.com/recaptcha/admin
2. Add to contact.html before submit button:
```html
<div class="g-recaptcha" data-sitekey="YOUR_SITE_KEY"></div>
<script src="https://www.google.com/recaptcha/api.js"></script>
```
3. Verify in send_contact.php:
```php
$recaptcha_secret = "YOUR_SECRET_KEY";
$recaptcha_response = $_POST['g-recaptcha-response'];
$verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}");
$captcha_success = json_decode($verify);
if (!$captcha_success->success) {
    // Reject submission
}
```

---

## Alternative: Use PHPMailer for Better Control

For more advanced email handling:

1. Download PHPMailer: https://github.com/PHPMailer/PHPMailer
2. Configure with GoDaddy SMTP:
```php
$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = 'relay-hosting.secureserver.net';
$mail->Port = 25;
$mail->SMTPAuth = false;
```

---

## Support Resources

- **GoDaddy PHP Documentation:** https://www.godaddy.com/help/php-31217
- **GoDaddy Email Troubleshooting:** https://www.godaddy.com/help/email-31935
- **PHP mail() Reference:** https://www.php.net/manual/en/function.mail.php

---

## Quick Checklist

Before deploying:
- [ ] Updated email address in send_contact.php (Line 9)
- [ ] Created domain email address in GoDaddy
- [ ] Uploaded send_contact.php to public_html
- [ ] Uploaded updated contact.html
- [ ] Set send_contact.php permissions to 644
- [ ] Tested form submission on live site
- [ ] Checked inbox and spam folder
- [ ] Verified reply-to address works

---

**Your PHP contact form is ready! 📧**

All emails will be sent through GoDaddy's SMTP server automatically.
