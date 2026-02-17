# API Endpoints & Frontend URLs

## Base URL (XAMPP)
```
http://localhost/user-authentication/
```

---

## Frontend Pages (Browser)

| Page | URL |
|------|-----|
| **Register** | http://localhost/user-authentication/front-end/html/register.html |
| **Login** | http://localhost/user-authentication/front-end/html/login.html |
| **Profile** | http://localhost/user-authentication/front-end/html/profile.html |

**Flow:** Register → Login → Profile → Logout

---

## Backend API Endpoints (POST)

| Endpoint | URL | Parameters | Description |
|----------|-----|------------|-------------|
| **Register** | http://localhost/user-authentication/back-end/api/register.php | `name`, `email`, `confirm_email`, `password` | Store user in MySQL |
| **Login** | http://localhost/user-authentication/back-end/api/login.php | `email`, `password` | Validate, generate token, store session in **Redis only** |
| **Get Profile** | http://localhost/user-authentication/back-end/api/getProfile.php | `token` | Session check (Redis), return profile, store/update profile snapshot in MongoDB |
| **Update Profile** | http://localhost/user-authentication/back-end/api/updateProfile.php | `token`, `age`, `dob`, `contact` | Update profile (Redis session check) |
| **Logout** | http://localhost/user-authentication/back-end/api/logout.php | `token` | Update profile (last_logout) in MongoDB, delete session from Redis |

---

## Quick Reference — Your Endpoints

| Action | Endpoint |
|--------|----------|
| **Register** | `POST http://localhost/user-authentication/back-end/api/register.php` |
| **Login** | `POST http://localhost/user-authentication/back-end/api/login.php` |
| **Profile** (get) | `POST http://localhost/user-authentication/back-end/api/getProfile.php` |
| **Logout** | `POST http://localhost/user-authentication/back-end/api/logout.php` |

---

## Testing with cURL / Postman

### 1. Register
```http
POST http://localhost/user-authentication/back-end/api/register.php
Content-Type: application/x-www-form-urlencoded

name=John Doe&email=john@example.com&confirm_email=john@example.com&password=123456
```

### 2. Login
```http
POST http://localhost/user-authentication/back-end/api/login.php
Content-Type: application/x-www-form-urlencoded

email=john@example.com&password=123456
```
Response: `{"status":"success","token":"..."}` — use this token for profile/logout

### 3. Get Profile
```http
POST http://localhost/user-authentication/back-end/api/getProfile.php
Content-Type: application/x-www-form-urlencoded

token=YOUR_TOKEN_HERE
```

### 4. Update Profile
```http
POST http://localhost/user-authentication/back-end/api/updateProfile.php
Content-Type: application/x-www-form-urlencoded

token=YOUR_TOKEN_HERE&age=25&dob=1999-01-15&contact=9876543210
```

### 5. Logout
```http
POST http://localhost/user-authentication/back-end/api/logout.php
Content-Type: application/x-www-form-urlencoded

token=YOUR_TOKEN_HERE
```

---

## Tech Stack Summary

| Layer | Tech |
|-------|------|
| Frontend | HTML, Bootstrap CSS, jQuery, AJAX |
| Backend | PHP (no framework) |
| User data | MySQL (users table; prepared statements) |
| **Session** | **Redis only** (no MySQL session storage) |
| **Profile storage** | MongoDB Atlas (`profiles` collection: user profile documents / snapshots) |
