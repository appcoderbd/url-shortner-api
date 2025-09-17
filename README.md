
````markdown
# Laravel Short URL API

This project is a **Short URL Generator API** built with Laravel.  
It includes **user authentication** (register & login) and **short URL management** where each user can create and manage their own short URLs.  

---

## 📌 Features

- **User Authentication**
  - User Registration
  - User Login
  - Token-based API authentication with Laravel Sanctum

- **Short URL Management**
  - Generate short URLs from original URLs
  - Each short URL belongs to a specific user
  - Redirect to the original URL using the short link
  - Track click counts for each short URL

---

## ⚙️ Installation

Follow these steps to set up the project locally:

```bash
# 1. Clone the repository
git clone https://github.com/your-username/short-url-api.git

# 2. Go to the project folder
cd short-url-api

# 3. Install dependencies
composer install

# 4. Copy .env file
cp .env.example .env

# 5. Generate app key
php artisan key:generate

# 6. Configure database in .env
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# 7. Run migrations
php artisan migrate

# 8. Start the server
php artisan serve
````

---

## 🔐 Authentication

This API uses **Laravel Sanctum** for authentication.
You must register/login first and then use the token to access protected routes.

### Register

`POST /api/register`

```json
{
  "name": "Nazim Uddin",
  "email": "nazim@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

### Login

`POST /api/login`

```json
{
  "email": "nazim@example.com",
  "password": "password"
}
```

Response:

```json
{
  "token": "your_api_token_here"
}
```

👉 Use this token in your request header:

```
Authorization: Bearer your_api_token_here
```

---

## 🔗 Short URL Endpoints

### Create Short URL

`POST /api/short-urls`

```json
{
  "original_url": "https://www.google.com"
}
```

Response:

```json
{
  "message": "Short URL created successfully",
  "short_url": "http://127.0.0.1:8000/s/abc123",
  "data": {
    "id": 1,
    "original_url": "https://www.google.com",
    "short_code": "abc123",
    "click_count": 0,
    "user_id": 1
  }
}
```

### Redirect Short URL

`GET /s/{short_code}`
👉 Example: Visiting `/s/abc123` will redirect to the original URL.

---

## 🗂️ Database Structure

### `users` table

* id
* name
* email
* password

### `short_urls` table

* id
* user\_id
* original\_url
* short\_code
* click\_count

---

## 🚀 Future Improvements

* URL expiration feature
* Custom short codes
* Analytics dashboard for tracking clicks

---

## 👨‍💻 Author

**Nazim Uddin (Moni)**
📌 Laravel & Android Developer

```

---

