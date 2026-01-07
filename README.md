# Laravel Eloquent Project

A small Laravel application demonstrating Eloquent ORM relationships and CRUD operations.

## Overview

This project implements a **User-Post relationship** where:
- Users have many Posts (one-to-many)
- Posts belong to a User
- All database operations use Eloquent ORM (no raw SQL)

## Features

- ✅ Eloquent models with relationships (`hasMany` / `belongsTo`)
- ✅ Full CRUD operations for Users and Posts
- ✅ Resource controllers with proper type hints
- ✅ Web interface for managing data
- ✅ Form validation
- ✅ Eager loading relationships

## Project Structure

```
app/
├── Http/Controllers/
│   ├── UserController.php    # User CRUD operations
│   └── PostController.php     # Post CRUD operations
└── Models/
    ├── User.php               # User model with hasMany(Post)
    └── Post.php               # Post model with belongsTo(User)

database/migrations/
├── 0001_01_01_000000_create_users_table.php
└── 2026_01_07_172228_create_posts_table.php

resources/views/
├── layouts/app.blade.php
├── users/                     # User views (index, create, show, edit)
└── posts/                     # Post views (index, create, show, edit)

routes/
└── web.php                    # Resource routes
```

## Database Schema

### Users Table
- `id` (primary key)
- `name`
- `email` (unique)
- `password` (hashed)
- `timestamps`

### Posts Table
- `id` (primary key)
- `user_id` (foreign key → users.id)
- `title`
- `content`
- `timestamps`

## Installation & Setup

1. **Install dependencies:**
   ```bash
   composer install
   ```

2. **Configure environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Run migrations:**
   ```bash
   php artisan migrate
   ```

4. **Start the server:**
   ```bash
   php artisan serve
   ```

5. **Access the application:**
   - Open `http://localhost:8000`
   - Navigate to Users or Posts sections

## Routes

| Method | URI | Action | Description |
|--------|-----|--------|-------------|
| GET | `/users` | index | List all users |
| GET | `/users/create` | create | Show create form |
| POST | `/users` | store | Store new user |
| GET | `/users/{user}` | show | Show user details |
| GET | `/users/{user}/edit` | edit | Show edit form |
| PUT | `/users/{user}` | update | Update user |
| DELETE | `/users/{user}` | destroy | Delete user |
| GET | `/posts` | index | List all posts |
| GET | `/posts/create` | create | Show create form |
| POST | `/posts` | store | Store new post |
| GET | `/posts/{post}` | show | Show post details |
| GET | `/posts/{post}/edit` | edit | Show edit form |
| PUT | `/posts/{post}` | update | Update post |
| DELETE | `/posts/{post}` | destroy | Delete post |

## Eloquent Relationships

### User Model
```php
public function posts(): HasMany
{
    return $this->hasMany(Post::class);
}
```

### Post Model
```php
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
```

## Usage Examples

### Accessing relationships:
```php
// Get user's posts
$user = User::find(1);
$posts = $user->posts;

// Get post's user
$post = Post::find(1);
$user = $post->user;

// Eager loading
$users = User::with('posts')->get();
$posts = Post::with('user')->get();
```

## Technologies

- **Laravel 12** - PHP Framework
- **Eloquent ORM** - Database abstraction
- **SQLite** - Database (default)
- **Blade** - Templating engine

## License

MIT
