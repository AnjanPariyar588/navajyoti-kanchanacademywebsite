# Navajyoti & Kanchan Academy — Website V27

## Official base
V27 is rebuilt from the uploaded **V26 ZIP** as the official base. No V28 or later version was used.

## Main fixes
- Preserved the three achievement picture positions:
  1. `assets/sports-champions.jpg` — **Rastrapati Running Shield**
  2. `assets/rastrapati-running-shield.jpg` — **First Prize — PABSON Volleyball Tournament (boys and girls)**
  3. `assets/student-achievement.jpg` — **Table Tennis Champions**
- Public Achievements page now reads from the database, with a safe fallback to the correct three records.
- Public Gallery now reads from the database and falls back to the bundled gallery data when necessary.
- Gallery and achievement images support the existing admin upload system.
- Admission now offers exactly: Montessori, Nursery, LKG, UKG, Grade 1 through Grade 10.
- Grade 9 requires one choice from each group:
  - Economics **OR** Optional Mathematics
  - Account **OR** Computer Science
- Contact and admission forms validate input and save to MySQL.
- Admin login, CSRF protection, password hashing, CRUD functions and CSV admission export are retained and cleaned up.
- Mobile navigation, image lightbox, keyboard accessibility, focus states and responsive layout were improved.
- `notices.html` is retained as a compatibility redirect to the working `notices.php`.
- Uploads are restricted to image types and the included `uploads/.htaccess` prevents direct execution of server-side script files.

## XAMPP setup
1. Extract this folder directly into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open phpMyAdmin and import `database.sql`.
4. Visit `http://localhost/Navajyoti_Kanchan_Academy_Website_V27/admin/create_admin.php`.
5. Create the first admin account.
6. Delete or rename `admin/create_admin.php` after creating the account.
7. Sign in at `admin/login.php`.

### Database configuration
The default V27 configuration is:
- Host: `localhost`
- Database: `nka_school`
- User: `root`
- Password: empty

If your MySQL root account has a password, edit `config.php` before using the site.

## Important
The ZIP contains the V27 project files directly inside the V27 folder. There is **no V26 folder nested inside V27**.
