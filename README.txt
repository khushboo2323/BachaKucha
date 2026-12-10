# Bacha Kucha – Home Food Donation Website

A PHP + MySQL student project for sharing **homemade vegetarian surplus food only**. It is not a restaurant or franchise marketplace.

## Features
- Household donor, NGO, volunteer and admin account roles
- Registration, login, logout and password hashing
- Donor food listing with photo, quantity, preparation date/time, safe-consumption deadline, storage and pickup details
- Vegetarian-only enforcement in the donation form and database (`food_type` is an ENUM containing only `vegetarian`)
- Public page to browse available food
- NGO/volunteer pickup requests
- Donor dashboard and basic admin listing moderation
- Responsive navy/coral/cream interface

## Run with XAMPP
1. Copy the `bacha_kucha` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql`.
5. Check `config.php` (default XAMPP settings are `root` with blank password).
6. Open `http://localhost/bacha_kucha/`.
7. Register a household donor, NGO or volunteer account.
8. To create the first admin, open `http://localhost/bacha_kucha/setup_admin.php` once.
   - Email: `admin@bachakucha.local`
   - Password: `Admin@123`
9. **Immediately delete `setup_admin.php`** after it has run. Change the admin password before any real deployment.

## Important notes
- This is a local college-project starter, not production-ready software.
- The sample does not independently verify NGOs, authenticate food safety, send email/SMS alerts, or provide live maps.
- The safe-consumption deadline is entered by the donor. It is not a food-safety guarantee. Never list food that has been stored or handled unsafely.
- Add a real verification workflow, HTTPS, rate limiting, secure image scanning, stronger admin controls and privacy review before public deployment.
- Only vegetarian food is allowed. Do not list meat, fish, eggs or food containing them.
