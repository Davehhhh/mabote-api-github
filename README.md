# MaBote.ph API Server

This is the REST API server for the MaBote.ph smart recycling system - a Capstone 2 project focused on environmental sustainability through smart recycling technology.

## 🚀 Features

- **User Authentication** - Registration, login, password management
- **Wallet Management** - Points tracking and balance updates
- **Transaction Processing** - Bottle deposits and reward redemptions
- **Notification System** - Real-time alerts and updates
- **Profile Management** - User information and image uploads
- **Machine Integration** - Smart bin status and communication
- **Analytics** - Environmental impact and user statistics
- **Leaderboard** - Community rankings and achievements

## 📋 API Endpoints

### Authentication
- `POST /login.php` - User login
- `POST /signup_extended.php` - User registration
- `POST /forgot_password.php` - Password reset request
- `POST /reset_password.php` - Password reset confirmation
- `POST /change_password.php` - Change user password

### User Management
- `GET /get_profile.php` - Get user profile
- `POST /update_profile.php` - Update user information
- `POST /upload_profile_image.php` - Upload profile picture

### Wallet & Transactions
- `GET /get_wallet.php` - Get wallet balance and history
- `POST /scan.php` - Process QR code scan (bottle deposit)
- `POST /finalize_deposit.php` - Complete bottle deposit
- `GET /transactions.php` - Get transaction history

### Rewards System
- `GET /list_rewards.php` - Get available rewards
- `POST /claim_reward.php` - Claim a reward

### Notifications
- `GET /notifications.php` - Get user notifications
- `GET /notification_count.php` - Get unread notification count
- `POST /mark_notifications_read.php` - Mark notifications as read
- `POST /mark_single_notification_read.php` - Mark single notification as read
- `POST /delete_single_notification.php` - Delete notification
- `POST /delete_read_notifications.php` - Delete read notifications
- `POST /delete_all_notifications_clean.php` - Delete all notifications
- `POST /send_notification.php` - Send notification to user

### Analytics & Community
- `GET /leaderboard.php` - Get community leaderboard
- `GET /machine_status.php` - Get smart bin status

### Admin Tools
- `POST /add_points_simple.php` - Add points to user (admin)
- `POST /simulate_bottle_deposit.php` - Simulate bottle deposit (testing)

## 🛠️ Setup Instructions

### Prerequisites
- XAMPP (Apache + MySQL + PHP 8.0+)
- Web browser
- MySQL database

### Installation

1. **Clone this repository:**
   ```bash
   git clone https://github.com/YOUR_USERNAME/mabote-api.git
   ```

2. **Copy files to XAMPP:**
   ```bash
   # Copy all files to C:\xampp\htdocs\mabote_api\
   ```

3. **Setup Database:**
   - Start XAMPP
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create database: `mabote_db`
   - Import the database schema (see Database Setup section)

4. **Configure Database Connection:**
   - Edit `db.php`:
     ```php
     $host = '127.0.0.1';
     $port = 3306;  // XAMPP MySQL port
     $username = 'root';
     $password = '';  // Empty password for XAMPP default
     $database = 'mabote_db';
     ```

5. **Test API:**
   ```bash
   # Test login endpoint
   curl -X POST http://localhost/mabote_api/login.php \
        -H "Content-Type: application/json" \
        -d '{"email":"test@example.com","password":"password123"}'
   ```

## 🗄️ Database Setup

The API requires the following database tables:
- `users` - User accounts and profiles
- `wallet` - User wallet balances
- `transactions` - Bottle deposit transactions
- `redemption` - Reward redemption records
- `machines` - Smart bin machine information
- `notifications` - User notification system
- `reward` - Available rewards
- `qr_codes` - QR code management
- `sessions` - User session management
- `points_history` - Points transaction history
- And more...

**Database Schema:** Use the `SIMPLE_18_TABLES.sql` file from the main MaBote.ph project.

## 📱 Mobile App Integration

This API works with the MaBote.ph Flutter mobile app:

**API Base URL:** `http://YOUR_SERVER_IP/mabote_api/`

**Example Flutter configuration:**
```bash
flutter run --dart-define=API_BASE_URL=http://192.168.1.100/mabote_api
```

## 🔧 API Configuration

### CORS Headers
The API includes CORS headers for cross-origin requests:
```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
```

### Response Format
All API responses follow this format:
```json
{
  "success": true,
  "message": "Operation successful",
  "data": { ... }
}
```

### Error Handling
Error responses:
```json
{
  "success": false,
  "message": "Error description"
}
```

## 🔐 Security Features

- **Password Hashing** - bcrypt encryption
- **SQL Injection Prevention** - Prepared statements
- **Input Validation** - Data sanitization
- **Session Management** - Secure token handling
- **CORS Protection** - Cross-origin request control

## 📊 Testing

### Manual Testing
Use tools like Postman or curl to test endpoints:

```bash
# Test user registration
curl -X POST http://localhost/mabote_api/signup_extended.php \
     -H "Content-Type: application/json" \
     -d '{
       "first_name": "John",
       "last_name": "Doe",
       "email": "john@example.com",
       "password": "password123",
       "phone": "09123456789",
       "address": "123 Main St",
       "barangay": "Barangay 1",
       "city": "Manila"
     }'
```

### Automated Testing
Create test scripts for each endpoint to ensure functionality.

## 🚀 Deployment

### Production Setup
1. **Use HTTPS** - SSL certificate required
2. **Update CORS** - Restrict to specific domains
3. **Database Security** - Use strong passwords
4. **Error Logging** - Implement proper logging
5. **Rate Limiting** - Prevent abuse

### Environment Variables
For production, use environment variables for sensitive data:
```php
$host = $_ENV['DB_HOST'] ?? 'localhost';
$username = $_ENV['DB_USERNAME'] ?? 'root';
$password = $_ENV['DB_PASSWORD'] ?? '';
```

## 📁 File Structure

```
mabote_api/
├── db.php                    # Database configuration
├── login.php                 # User authentication
├── signup_extended.php       # User registration
├── get_wallet.php            # Wallet management
├── transactions.php          # Transaction history
├── notifications.php         # Notification system
├── leaderboard.php           # Community rankings
├── uploads/                  # File uploads
│   └── profile_images/       # User profile pictures
└── ...
```

## 🔗 Related Projects

- **Flutter App**: [mabote-flutter-app](https://github.com/YOUR_USERNAME/mabote-flutter-app)
- **Admin Panels**: [mabote-admin-panels](https://github.com/YOUR_USERNAME/mabote-admin-panels)
- **Smart Bin Hardware**: ESP32 Arduino code

## 📞 Support

For issues or questions:
- Create an issue in this repository
- Contact the development team
- Check the documentation in related repositories

## 📄 License

This project is part of the MaBote.ph Capstone 2 project for environmental sustainability.

## 🌱 Environmental Impact

MaBote.ph promotes:
- **Waste Reduction** - Smart recycling incentives
- **Community Engagement** - Gamified recycling
- **Data-Driven Insights** - Environmental impact tracking
- **Sustainable Technology** - IoT-powered solutions

---

**MaBote.ph** - Smart Recycling System for Environmental Sustainability











