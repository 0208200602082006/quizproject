# TODO: Integrate Gmail OTP Verification System

## Step 1: Database Schema Updates
- [x] Alter `users` table: Add `verified` TINYINT(1) DEFAULT 0
- [x] Create `otp_verifications` table: `id` (auto), `email` VARCHAR(255), `otp_hash` VARCHAR(255), `expiry` DATETIME

## Step 2: Registration Logic
- [x] Modify `register.php`: After user insert, generate 6-digit OTP, hash it, store in `otp_verifications` with expiry (5 min), send OTP email via Gmail SMTP, redirect to `verify_otp.php` (pass email via session)

## Step 3: OTP Sending Code
- [x] Install PHPMailer library in `lib/PHPMailer/`
- [x] Create `send_otp.php`: Function to send OTP email using Gmail SMTP (configure with app password)

## Step 4: OTP Verification Code
- [x] Create `verify_otp.php`: Form for OTP input, verify OTP (check hash, expiry), if valid: set `verified=1`, delete OTP, redirect to login; else show error

## Step 5: Login Verification Code
- [x] Modify `login.php`: After password verify, check `verified=1`; if not, redirect to `verify_otp.php` with message

## Step 6: Folder/File Structure
- [x] Ensure `lib/PHPMailer/` exists for PHPMailer library
- [x] `send_otp.php` (OTP sending function)
- [x] `verify_otp.php` (new verification page)

## Followup Steps
- [x] Download and place PHPMailer in `lib/` (from https://github.com/PHPMailer/PHPMailer/releases)
- [x] Run database schema updates from `otp_schema.sql`
- [x] Configure Gmail credentials in `send_otp.php` (use app password, not regular password)
- [x] Test registration → OTP email → verification → login flow
- [x] Ensure Gmail app password is set for SMTP (enable 2FA and generate app password)
