# User Authentication System

A full-stack authentication system using **MySQL**, **Redis**, and **MongoDB Atlas**.

## Tech Stack

| Component | Technology |
|-----------|------------|
| **Database (Users)** | MySQL (localhost) |
| **Session/Cache** | Redis (localhost) |
| **Profile storage** | MongoDB Atlas (Cloud) |
| **Backend** | PHP |
| **Frontend** | HTML, Bootstrap, jQuery |

## Architecture Flow

### 1. Register Page
- User submits: username, email, password
- Backend: Validates → Hashes password (bcrypt) → Stores in **MySQL** `users` table
- Stores initial profile document in **MongoDB Atlas** `profiles` collection

### 2. Login Page
- User submits: email, password
- Backend: Fetches user from **MySQL** → Verifies password with `password_verify()`
- On success: Generates token → Stores `token:userId` in **Redis** (TTL 3600s)
- Updates `last_login` in **MongoDB Atlas** `profiles` collection
- Returns token to frontend (stored in localStorage)

### 3. Profile Page
- Frontend sends token with every request
- Backend: Fetches userId from **Redis** using token
- If valid: Returns/updates profile (age, dob, contact) from **MySQL**

### 4. Logout
- Frontend sends token
- Backend: Updates `last_logout` in **MongoDB Atlas** `profiles` collection → Deletes token from **Redis**

## Setup

### Prerequisites
1. **XAMPP** (Apache + PHP + MySQL)
2. **Redis** (localhost, port 6379) - install Redis server and PHP Redis extension
3. **PHP extensions**: `mysqli` (built-in), `redis` (PECL), `mongodb` (Composer)

### Steps
1. Start Apache and MySQL in XAMPP
2. Start Redis: `redis-server`
3. Create database: Run `back-end/database/schema.sql` in phpMyAdmin
4. Install dependencies: `composer install` (in project root)
5. Open: `http://localhost/user-auterntication/front-end/html/login.html`

## File Structure

```
user-auterntication/
├── back-end/
│   ├── api/           # API endpoints
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── getProfile.php
│   │   ├── updateProfile.php
│   │   └── logout.php
│   ├── config/        # DB connections
│   │   ├── mysql.php
│   │   ├── redis.php
│   │   └── mongodb.php
│   └── database/
│       └── schema.sql
└── front-end/
    ├── html/          # Pages
    │   ├── login.html
    │   ├── register.html
    │   └── profile.html
    └── js/            # Client logic
        ├── login.js
        ├── register.js
        ├── profile.js
        └── logout.js
```

## Interview Q&A

**Q: Why Redis for sessions?**
- Fast in-memory lookup
- Built-in TTL (auto-expiry)
- Stateless backend (no server-side session storage)

**Q: Why MongoDB Atlas for profile snapshots?**
- Cloud-hosted, scalable for profile snapshots and non-relational metadata
- Document model fits variable/profile fields (contact, dob, etc.)
- Separate from transactional MySQL data

**Q: Security measures?**
- Passwords hashed with `password_hash()` (bcrypt)
- Prepared statements (SQL injection prevention)
- Token-based auth (no session fixation)

**Note:** For production, move MongoDB credentials from `config/mongodb.php` to environment variables.
