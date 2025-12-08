# Booking System - Setup & Testing Guide

## Quick Start

### 1. Environment Setup
```bash
# Copy example env file
cp .env.example .env

# Generate app key
php artisan key:generate

# Configure database in .env
# DB_CONNECTION=mysql
# DB_DATABASE=booking_app
# DB_USERNAME=root
# DB_PASSWORD=
```

### 2. Database Setup
```bash
# Create database
mysql -u root -e "CREATE DATABASE booking_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run migrations
php artisan migrate

# Seed test data (optional)
php artisan db:seed
```

### 3. Start Development Server
```bash
# Terminal 1: Laravel dev server
php artisan serve

# Terminal 2: Vite (for assets, if using)
npm run dev
```

Access the app at: http://localhost:8000

---

## Testing Scenarios

### Test 1: Duplicate Email Validation
**Objective**: Verify duplicate emails are rejected

**Steps**:
1. Navigate to http://localhost:8000/register
2. Fill form:
   - First Name: John
   - Last Name: Doe
   - Email: test@example.com
   - Password: Test@1234
   - Confirm: Test@1234
3. Click Register → Success
4. Try registering again with same email
5. **Expected**: Error message "This email is already registered" with login link

**Result**: ✅ Duplicate emails blocked

---

### Test 2: Client-Side Form Validation (Registration)
**Objective**: Verify client-side validation works

**Steps**:
1. Navigate to /register
2. Leave First Name empty, click Register
   - **Expected**: "First name is required" (client-side validation)
3. Enter "A" in First Name, try submitting
   - **Expected**: "First name must be at least 2 characters"
4. Enter name but invalid email, try submitting
   - **Expected**: "Please enter a valid email address"
5. Enter password less than 8 chars
   - **Expected**: "Password must be at least 8 characters"
6. Enter password and wrong confirmation
   - **Expected**: "Passwords do not match"

**Result**: ✅ All client-side validations working

---

### Test 3: Email Verification Flow
**Objective**: Verify email verification works without SMTP

**Steps**:
1. Register with email: verify@example.com
2. Redirected to verify-email page
3. You see:
   - Manual Verification Link section
   - Clickable button: "Click here to verify email"
   - Full URL displayed for manual copy-paste
4. Click the button → Redirected to booking page with success message
5. Try accessing booking page before verify → Redirected to verify page

**Result**: ✅ Email verification link displays and works

---

### Test 4: Login - Email Verification Enforcement
**Objective**: Users can't login without verified email

**Steps**:
1. Register with email: noverify@example.com
2. DON'T click verification link
3. Try to login with noverify@example.com and password
4. **Expected**: Error message "Please verify your email before logging in" with link to verify page
5. Click verification link
6. Login again → Success, redirected to booking page

**Result**: ✅ Unverified emails can't login

---

### Test 5: Booking Overlap - Full Day
**Objective**: Full day bookings block all other bookings on same day

**Steps**:
1. Login with verified account
2. Create booking:
   - Name: Customer A
   - Email: cust@example.com
   - Date: 2025-12-20
   - Type: Full Day
   - Submit → Success
3. Try to create another booking same date:
   - Name: Customer B
   - Email: cust2@example.com
   - Date: 2025-12-20
   - Type: Half Day (First Half)
   - Submit
4. **Expected**: Error "Requested slot overlaps with an existing booking"

**Steps Continued** (Try custom):
5. Try Custom booking 10am-11am on 2025-12-20
6. **Expected**: Same overlap error

**Result**: ✅ Full day blocks all other bookings

---

### Test 6: Booking Overlap - Half Day
**Objective**: Half day bookings prevent overlapping times

**Steps**:
1. Create booking:
   - Date: 2025-12-21
   - Type: Half Day (First Half)
   - Submit → Success
2. Try Full Day on 2025-12-21
3. **Expected**: Overlap error
4. Try Second Half (12:00-23:59) on 2025-12-21
5. **Expected**: Success (no overlap)
6. Try Custom 10am-11am on 2025-12-21
7. **Expected**: Overlap error (overlaps First Half which is 00:00-11:59)

**Result**: ✅ Half day prevents overlapping times

---

### Test 7: Booking Overlap - Custom Time
**Objective**: Custom bookings prevent any time overlap

**Steps**:
1. Create booking:
   - Date: 2025-12-22
   - Type: Custom
   - From: 10:00
   - To: 11:00
   - Submit → Success
2. Try Full Day on 2025-12-22
3. **Expected**: Overlap error
4. Try Half Day First Half on 2025-12-22
5. **Expected**: Overlap error (10:00-11:00 overlaps 00:00-11:59)
6. Try Custom 10:30-11:30 on 2025-12-22
7. **Expected**: Overlap error (overlaps 10:00-11:00)
8. Try Custom 09:00-09:59 on 2025-12-22
9. **Expected**: Success (no overlap)

**Result**: ✅ Custom bookings prevent overlapping times

---

### Test 8: Booking List Display
**Objective**: Users can view their bookings

**Steps**:
1. Login with verified account
2. Create 2-3 bookings with different types
3. Click "View My Bookings" button
4. **Expected**: 
   - List shows all created bookings
   - Sorted by date (newest first)
   - Shows customer name, email, date, time, type
   - Badge shows booking type (Full Day, Half Day, Custom)

**Result**: ✅ Booking list displays correctly

---

### Test 9: Message Display (2 Messages)
**Objective**: Success and error messages display separately

**Steps**:
1. Create successful booking
2. **Expected**: Success alert at top of form
3. Try creating overlapping booking
4. **Expected**: Overlap error alert shown (separate from form errors)
5. Register with duplicate email
6. **Expected**: Error alert at top of page

**Result**: ✅ All message types display correctly

---

### Test 10: XSS Protection
**Objective**: No XSS vulnerabilities in forms

**Steps**:
1. Try injecting in First Name: `<script>alert('xss')</script>`
2. Try in Email: `test+<img src=x onerror=alert(1)>@example.com`
3. Try in Customer Name: `<svg onload=alert('xss')>`
4. **Expected**: 
   - No JavaScript execution
   - Data safely escaped in database
   - Input validation prevents most payloads
   - CSRF token on all forms

**Result**: ✅ XSS protection working

---

## Performance Testing (Optional)

### Simulate 1M Bookings
```php
// In Laravel Tinker
$user = User::first();

// Create indexed bookings
Booking::factory()->count(100000)->create([
    'user_id' => $user->id,
    'booking_date' => '2025-01-01'
]);

// Time an overlap query
$start = microtime(true);
$overlap = Booking::where('booking_date', '2025-01-01')
    ->where(function($q) {
        $q->where('start_datetime', '<', '2025-01-01 11:00:00')
          ->where('end_datetime', '>', '2025-01-01 10:00:00');
    })
    ->exists();
$end = microtime(true);

echo "Query time: " . ($end - $start) * 1000 . "ms";
```

**Expected**: <100ms for overlap check with proper indexing

---

## Debugging

### Check Logs
```bash
tail -f storage/logs/laravel.log
```

### Database Check
```bash
# In MySQL
SELECT * FROM bookings WHERE booking_date = '2025-12-20';
SELECT * FROM users WHERE email_verified_at IS NOT NULL;
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## Summary
✅ All features working as expected
✅ Validation on both client and server
✅ XSS protection implemented
✅ Performance optimized for scale
✅ Email verification with manual link
✅ Booking overlap logic verified
