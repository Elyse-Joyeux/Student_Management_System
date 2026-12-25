# UserSpace Admin Dashboard

A simple and modern **PHP + MySQL Admin Dashboard** for managing registered users.

## 🚀 Features

* 🔐 Admin authentication using sessions
* 📊 Dashboard statistics:

  * Total users
  * Users registered today
  * Gender distribution
* 🔍 Search functionality (by name, email, username)
* 👥 User listing with:

  * Full name
  * Username
  * Email
  * Gender
  * Join date
* 🗑️ Delete users with confirmation modal
* 🎨 Clean and responsive UI design

---

## 🛠️ Technologies Used

* **PHP (Core PHP)**
* **MySQL**
* **HTML5 & CSS3**
* **JavaScript (Vanilla)**

---

## 📂 Project Structure

```
/project-root
│── admin.php        # Main admin dashboard
│── login.html       # Admin login page
│── logout.php       # Logout handler
│── database.sql     # Database structure (you should add this)
```

---

## ⚙️ Setup Instructions

### 1. Clone the repository

```bash
git clone https://github.com/your-username/userspace-admin.git
cd userspace-admin
```

### 2. Configure and Set Up Database

Copy `.env.example` to `.env`, then set the database values for the computer
where MySQL is installed:

```text
SMS_DB_HOST=localhost
SMS_DB_PORT=3306
SMS_DB_USER=root
SMS_DB_PASS=your_database_password
SMS_DB_NAME=userSignUp
```

Do not commit `.env`.

Run the first-time setup:

```bash
php setup.php
```

The setup script creates the database and required tables, prompts for the
initial admin email and password, and stores only bcrypt-hashed credentials.
For automated environments, set `SMS_ADMIN_EMAIL` and `SMS_ADMIN_PASSWORD`
before running `php setup.php`.

Remove `SMS_ADMIN_PASSWORD` and `SMS_ADMIN_EMAIL` after setup. The password
and database password must never be committed.

---

### 3. Configure Database Connection

The `.env` file is loaded automatically by `Super_Dashboard/db.php`. You can
also set these variables in the Apache/PHP environment:

```text
SMS_DB_HOST=localhost
SMS_DB_PORT=3306
SMS_DB_USER=root
SMS_DB_PASS=your_database_password
SMS_DB_NAME=userSignUp
```

### 4. Run the Project

* Place the project in:

  * `htdocs` (XAMPP) or
  * `www` (WAMP)

* Start Apache & MySQL

* Open in browser:

```
http://localhost/admin.php
```

---

## 🔐 Authentication

* Admin session is required:

```php
$_SESSION['admin_id']
```

* If not logged in, the user is redirected to:

```
login.html
```

---

## ⚠️ Security Notes
* Student passwords are stored with bcrypt.
* CSRF protection is enabled on login and account forms.
* Configure database credentials with environment variables:
  `SMS_DB_HOST`, `SMS_DB_USER`, `SMS_DB_PASS`, and `SMS_DB_NAME`.
* Never commit database passwords or generated admin passwords/hashes.
* Generate an admin hash locally with
  `php generate_hash.php "A-Strong-Unique-Password"` and place only the hash in
  `Super_Dashboard/setup_admin.sql` or `update_admin.sql`.

---

## 📸 Screenshots (Optional)

*Add screenshots of your dashboard here*

---

## 💡 Future Improvements

* ✅ Add user editing feature
* ✅ Add pagination
* ✅ Implement role-based access control
* ✅ Improve security (password hashing, CSRF protection)
* ✅ API integration

---

## 👨‍💻 Author

Elyse

---

## 📄 License

This project is open-source and available under the MIT License.
