# User Profile & Messaging System

A modern, feature-rich web application for user management and real-time messaging built with PHP, MySQL, and Tailwind CSS.

## 📋 Table of Contents

- [Features](#features)
- [Technologies Used](#technologies-used)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Configuration](#configuration)
- [Running the Application](#running-the-application)
- [Project Structure](#project-structure)
- [Usage Guide](#usage-guide)
- [Features Documentation](#features-documentation)
- [API Endpoints](#api-endpoints)
- [Security Features](#security-features)
- [Troubleshooting](#troubleshooting)

## ✨ Features

### User Authentication
- ✅ User registration with validation
- ✅ Secure login system
- ✅ Password hashing with bcrypt
- ✅ Session management
- ✅ Remember user state

### User Profile Management
- ✅ View profile page
- ✅ Edit profile information (name, email, phone)
- ✅ Upload and update profile picture
- ✅ Image validation and compression
- ✅ Automatic image resizing (400x400px)
- ✅ Support for JPG, PNG, GIF formats

### Messaging System
- ✅ Real-time messaging with AJAX polling
- ✅ Send text messages
- ✅ Send image messages
- ✅ Conversation list with preview
- ✅ Unseen message count
- ✅ Message read/unread status
- ✅ Message timestamps
- ✅ User search functionality
- ✅ Auto-refresh every 3 seconds
- ✅ Responsive chat interface

## 🛠 Technologies Used

### Backend
- **PHP 7.4+** - Server-side programming
- **MySQL 5.7+** - Database management
- **PDO** - Database abstraction layer
- **MVC Architecture** - Clean code organization

### Frontend
- **HTML5** - Markup
- **Tailwind CSS 3.x** - Styling (via CDN)
- **JavaScript (Vanilla)** - Interactivity
- **Font Awesome 6.x** - Icons

## 📦 Prerequisites

Before installing, ensure you have:

- **PHP 7.4 or higher**
- **MySQL 5.7 or higher** / MariaDB 10.3+
- **Apache/Nginx** web server with mod_rewrite enabled
- **Composer** (optional, not required for this project)
- **Web browser** (Chrome, Firefox, Safari, Edge)

### Recommended Setup Options

1. **XAMPP** (Windows/Mac/Linux) - Easiest for beginners
2. **WAMP** (Windows)
3. **MAMP** (Mac)
4. **LAMP** stack (Linux)
5. **Docker** (Advanced users)

## 📥 Installation

### Step 1: Clone or Download the Project

```bash
# Using Git
git clone <repository-url>
cd Assignment

# Or download and extract the ZIP file
```

### Step 2: Set Up Environment File

```bash
# Copy the example environment file
cp .env.example .env

# Edit .env with your database credentials
# For XAMPP default settings:
DB_HOST=localhost
DB_NAME=messaging_system
DB_USER=root
DB_PASS=
DB_PORT=3306
```

### Step 3: Configure Web Server

#### For XAMPP/WAMP/MAMP:

1. Copy the project folder to your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac)
   - **WAMP**: `C:\wamp64\www\`
   - **MAMP**: `/Applications/MAMP/htdocs/`

2. The final path should be: `htdocs/Assignment/`

#### For Apache (Production):

Create a Virtual Host configuration:

```apache
<VirtualHost *:80>
    ServerName messaging.local
    DocumentRoot "/path/to/Assignment/public"
    
    <Directory "/path/to/Assignment/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Add to `/etc/hosts`:
```
127.0.0.1 messaging.local
```

## 🗄 Database Setup

### Option 1: Using phpMyAdmin (Recommended for Beginners)

1. Open phpMyAdmin in your browser:
   - **XAMPP**: http://localhost/phpmyadmin
   - **WAMP**: http://localhost/phpmyadmin
   - **MAMP**: http://localhost:8888/phpmyadmin

2. Click on "Import" tab

3. Click "Choose File" and select `database/schema.sql`

4. Click "Go" to execute

### Option 2: Using MySQL Command Line

```bash
# Login to MySQL
mysql -u root -p

# Run the schema file
source /path/to/Assignment/database/schema.sql

# Or import directly
mysql -u root -p < database/schema.sql
```

### What the Schema Creates:

- **Database**: `messaging_system`
- **Tables**: 
  - `users` - User accounts
  - `messages` - Chat messages
- **Views**: 
  - `conversation_list` - Optimized conversation queries
- **Sample Data**: 3 demo users with messages

### Demo User Credentials:

| Username | Email | Password |
|----------|-------|----------|
| john_doe | john@example.com | password123 |
| jane_smith | jane@example.com | password123 |
| bob_wilson | bob@example.com | password123 |

## ⚙️ Configuration

### File Permissions (Linux/Mac)

```bash
# Make upload directories writable
chmod -R 755 public/uploads/
chmod -R 755 public/uploads/profiles/
chmod -R 755 public/uploads/messages/

# Secure config files
chmod 644 .env
chmod 644 config/config.php
```

### PHP Configuration

Ensure these settings in `php.ini`:

```ini
upload_max_filesize = 5M
post_max_size = 5M
file_uploads = On
session.gc_maxlifetime = 3600
```

## 🚀 Running the Application

### Using Built-in PHP Server (Development)

```bash
cd public
php -S localhost:8000

# Access at: http://localhost:8000
```

### Using XAMPP/WAMP/MAMP

1. Start Apache and MySQL services
2. Navigate to: http://localhost/Assignment/public

### Using Virtual Host

Navigate to your configured domain (e.g., http://messaging.local)

## 📁 Project Structure

```
Assignment/
├── config/
│   ├── config.php          # Main configuration file
│   └── Database.php        # Database connection class
├── controllers/
│   ├── AuthController.php      # Authentication logic
│   ├── ProfileController.php   # Profile management
│   └── MessageController.php   # Messaging logic
├── core/
│   ├── Controller.php      # Base controller class
│   ├── Model.php          # Base model class
│   └── Router.php         # URL routing system
├── database/
│   └── schema.sql         # Database schema with sample data
├── models/
│   ├── User.php           # User model
│   └── Message.php        # Message model
├── public/
│   ├── index.php          # Application entry point
│   ├── .htaccess          # Apache rewrite rules
│   ├── js/
│   │   └── chat.js        # Chat JavaScript
│   └── uploads/
│       ├── profiles/      # Profile pictures
│       └── messages/      # Message images
├── routes/
│   └── web.php            # Route definitions
├── views/
│   ├── layouts/
│   │   └── main.php       # Main layout template
│   ├── auth/
│   │   ├── login.php      # Login page
│   │   └── register.php   # Registration page
│   ├── profile/
│   │   ├── show.php       # Profile display
│   │   └── edit.php       # Profile edit form
│   └── messages/
│       └── index.php      # Messaging interface
├── .env.example           # Environment variables template
├── .htaccess              # Root htaccess
├── .gitignore             # Git ignore rules
└── README.md              # This file
```

## 📖 Usage Guide

### 1. Registration

1. Navigate to http://localhost/Assignment/public/register
2. Fill in the registration form:
   - Username (3-50 characters)
   - Email (valid email format)
   - Full Name (2-100 characters)
   - Phone (optional, max 20 characters)
   - Password (minimum 6 characters)
   - Confirm Password
3. Click "Create Account"
4. You'll be redirected to login page

### 2. Login

1. Navigate to http://localhost/Assignment/public/login
2. Enter your username and password
3. Click "Login"
4. You'll be redirected to the messages page

### 3. Profile Management

**View Profile:**
- Click your name in the top navigation
- Select "My Profile"

**Edit Profile:**
- Click "Edit Profile" button
- Update your information:
  - Change profile picture (max 5MB)
  - Update full name
  - Change email
  - Update phone number
- Click "Save Changes"

### 4. Messaging

**Start a Conversation:**
1. Go to Messages page
2. Use the search box to find users
3. Click on a user to start chatting

**Send Messages:**
- Type your message in the input box
- Press Enter or click "Send"
- Messages appear in real-time

**Send Images:**
- Click the image icon
- Select an image (max 5MB)
- Add optional text
- Click "Send"

**View Message Status:**
- ✓ Single check = Sent
- ✓✓ Double check (blue) = Seen

## 🔧 Features Documentation

### Authentication System

- **Password Security**: Uses PHP's `password_hash()` with bcrypt
- **Session Management**: Secure session handling with timeouts
- **Input Validation**: Both client-side and server-side validation
- **SQL Injection Protection**: PDO prepared statements

### Profile System

- **Image Upload**: 
  - Automatic validation (type, size)
  - Resizing to 400x400px
  - Compression for optimal storage
  - Old image deletion on update

### Messaging System

- **Real-time Updates**:
  - AJAX polling every 3 seconds
  - Automatic message refresh
  - Instant message delivery
  
- **Message Features**:
  - Text messages
  - Image messages
  - Read receipts
  - Timestamps
  - Conversation history

## 🔌 API Endpoints

### Authentication
- `GET /login` - Login page
- `POST /login` - Process login
- `GET /register` - Registration page
- `POST /register` - Process registration
- `GET /logout` - Logout user

### Profile
- `GET /profile` - View profile
- `GET /profile/edit` - Edit profile page
- `POST /profile/update` - Update profile

### Messages
- `GET /messages` - Messages page
- `GET /messages/conversation?user_id={id}` - Get conversation (AJAX)
- `POST /messages/send` - Send message (AJAX)
- `GET /messages/new?user_id={id}&last_message_id={id}` - Poll new messages (AJAX)
- `GET /messages/unseen-count` - Get unseen count (AJAX)

## 🔒 Security Features

1. **Password Hashing**: bcrypt algorithm with salt
2. **SQL Injection Prevention**: PDO prepared statements
3. **XSS Protection**: HTML escaping with `htmlspecialchars()`
4. **CSRF Protection**: Session-based validation
5. **File Upload Security**: 
   - Type validation
   - Size limits
   - Image verification
6. **Session Security**: 
   - Timeout after 1 hour
   - Secure session handling
7. **Input Validation**: 
   - Frontend validation
   - Backend validation
   - Sanitization

## 🐛 Troubleshooting

### "Database Connection Failed"
- Check MySQL is running
- Verify credentials in `.env`
- Ensure database `messaging_system` exists

### "404 Not Found" on all pages
- Enable Apache `mod_rewrite`
- Check `.htaccess` files exist
- Verify `AllowOverride All` in Apache config

### Images not uploading
- Check folder permissions: `chmod 755 public/uploads/`
- Verify PHP upload settings in `php.ini`
- Check file size limits

### Messages not updating
- Check JavaScript console for errors
- Ensure user is logged in
- Verify AJAX endpoints are accessible

### Session expired quickly
- Increase `SESSION_TIMEOUT` in `.env`
- Check PHP `session.gc_maxlifetime` setting

## 📝 Development Notes

### Adding New Features

1. **New Route**: Add to `routes/web.php`
2. **New Controller**: Create in `controllers/`
3. **New Model**: Create in `models/`
4. **New View**: Create in `views/`

### Database Migrations

To add new tables/columns:

```sql
-- Create migration file
-- database/migrations/001_add_feature.sql

ALTER TABLE users ADD COLUMN bio TEXT;
```

### Coding Standards

- Follow PSR-12 coding style
- Comment complex logic
- Use meaningful variable names
- Keep functions small and focused

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📄 License

This project is created for educational purposes.

## 👨‍💻 Author

Created as part of a PHP Developer Test Assignment

## 🙏 Acknowledgments

- Tailwind CSS for styling
- Font Awesome for icons
- PHP community for best practices

---

**Need Help?** Create an issue in the repository or contact the developer.

**Version**: 1.0.0  
**Last Updated**: November 2025
