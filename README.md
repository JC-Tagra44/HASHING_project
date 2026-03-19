# Lab_8 — Data Security Demo (MD5, SHA256, Bcrypt)

A comprehensive friend management system demonstrating encryption and hashing techniques with separate database tables for each encryption type.

## Setup

1. Place this folder in your XAMPP `htdocs` (already at `c:\xampp\htdocs\Lab_8`).
2. Start Apache and MySQL (XAMPP control panel).
3. Import the SQL file to create DB/tables:

```bash
# From phpMyAdmin or MySQL CLI
SOURCE c:/xampp/htdocs/Lab_8/create_tables.sql;
```

4. Open `http://localhost/Lab_8/login.php` and login with default credentials.

## Default Admin Credentials

```
Username: admin
Password: 12345
```

## Database Schema

The system uses **three separate tables** for different encryption types:

### `md5` Table
- Stores MD5 hashes of phone numbers
- Columns: `id`, `friend_id`, `number_md5`, `created_at`

### `sha256` Table
- Stores SHA-256 hashes of addresses
- Columns: `id`, `friend_id`, `address_sha256`, `created_at`

### `bcrypt` Table
- Stores Bcrypt hashes of email addresses
- Columns: `id`, `friend_id`, `email_bcrypt`, `created_at`

### `online_friends` Table
- Stores plain text friend data
- Columns: `id`, `name`, `gender`, `age`, `created_at`

### `admins` Table
- Stores admin credentials (Bcrypt hashed passwords)
- Columns: `id`, `username`, `password`, `created_at`

## Features

### Dashboard
- **View Plain Text**: Toggle to see plain text data in a table with columns:
  - ID | Name | Gender | Age | Actions (Edit only)

- **Hashed Data**: Toggle to see encrypted data in a table with columns:
  - ID | MD5 (Phone #) | SHA-256 (Address) | BCRYPT (Email) | Actions (Edit only)

### Friend Management
- **Add Friend**: Create new friends with plain text and hashing data
- **Edit Friend**: Update friend information and re-hash data
- **Organized Tables**: Each encryption type is stored separately in its own table

## UI Design

- Modern, minimalist aesthetic with clean spacing
- Responsive layout with professional styling
- Large, readable fonts (15-20px for table data)
- Blue action buttons with hover effects
- Toggle buttons for switching between Plain Text and Hashed views
- Proper word wrapping for long hash values

## Security Notes

- Admin passwords use **Bcrypt** (`password_hash`) for secure storage
- Email hashes stored in `bcrypt` table use **Bcrypt** for demonstration
- MD5 and SHA-256 are used for **educational purposes only**
  - ⚠️ Do not use MD5 for passwords in production systems
  - ⚠️ SHA-256 is acceptable for non-password data
  - ✅ Always use Bcrypt for password storage

## Usage Flow

1. **Login** → Enter admin credentials
2. **Dashboard** → View friends in Plain Text or Hashed Data view
3. **Add Friend** → Click "Add Friend" to create new entry
   - Plain fields: Name, Gender, Age
   - To be hashed: Number (MD5), Address (SHA256), Email (Bcrypt)
4. **Edit Friend** → Click "Edit" to update either plain or hashed data
5. **Logout** → Exit the system

## File Structure

```
Lab_8/
├── create_tables.sql      # Database schema (3 separate encryption tables)
├── db.php                 # Database connection & authentication
├── login.php              # Admin login page
├── register.php           # Admin registration page
├── dashboard.php          # Main dashboard with toggle views
├── add_friend.php         # Add new friend form
├── edit_friend.php        # Edit friend data
├── view_plain.php         # View plain text details
├── view_hashed.php        # View hashed details
├── logout.php             # Logout handler
├── assets/
│   └── styles.css         # Main stylesheet (minimalist design)
└── README.md              # This file
```
