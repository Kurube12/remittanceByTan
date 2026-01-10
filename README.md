# Financial Transaction Management System

A complete web-based financial transaction management system built with HTML, CSS, JavaScript, and PHP.

## Features

### Authentication
- Secure login system with role-based access (Admin, User)
- Session management
- Password hashing

### Admin Features
- Approve/reject transaction requests
- Add remittances (cash-in) directly
- Add cash-outs directly
- View all transaction history
- View comprehensive reports
- Manage user accounts
- Full system oversight

### User Features
- Submit remittance requests (cash-in)
- Submit cash-out requests
- View personal transaction history
- Check request status
- Track financial balance
- Access attendance statistics

## Installation

### Prerequisites
- XAMPP (or similar PHP/MySQL environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Steps

1. **Copy Files**
   - Place all files in `C:\xampp\htdocs\database-website\`

2. **Create Database**
   - Start XAMPP (Apache and MySQL)
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the `schema.sql` file to create the database and tables

3. **Configure Database Connection**
   - Open `php/db.php`
   - Update database credentials if needed (default uses XAMPP defaults)

4. **Access the System**
   - Open browser and go to: `http://localhost/database-website/`
   - Or directly: `http://localhost/database-website/index.html`

## Default Login Credentials

### Admin Account
- Username: `admin@example.com`
- Password: `admin123`

### User Accounts
- Username: `user1@example.com` / Password: `user123`
- Username: `user2@example.com` / Password: `user123`

## File Structure

```
database-website/
├── php/
│   ├── db.php                      # Database configuration
│   ├── check_session.php           # Session management
│   ├── login.php                   # Login handler
│   ├── register.php                # Registration handler
│   ├── logout.php                  # Logout handler
│   ├── add_remittance.php          # Add remittance
│   ├── add_cash_out.php            # Add cash-out
│   ├── add_request.php             # Create request
│   ├── approve_request.php         # Approve request
│   ├── get_transactions.php        # Fetch transactions
│   ├── get_total_cash.php          # Calculate totals
│   ├── get_pending_requests.php    # Fetch pending requests
│   └── ... (other helper files)
├── css/
│   └── style.css                   # Styling
├── js/
│   ├── login.js                    # Login functionality
│   ├── signup.js                   # Signup functionality
│   └── script.js                   # Main functionality
├── index.html                      # Login page
├── signup.html                     # Registration page
├── home.html                       # User dashboard
├── main.html                       # Admin dashboard
├── admin_settings.html             # Admin settings
├── history.html                    # Transaction history
├── transaction_view.html           # Transaction details
├── schema.sql                      # Database schema
└── README.md                       # Documentation
```

## Database Schema

### Tables
- **users** - User authentication and roles
- **remittances** - Cash-in transaction records
- **cash_out** - Cash-out transaction records
- **requests** - Pending transaction requests

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (ES6)
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Server**: Apache (XAMPP)
- **Libraries**: QR Code Generator

## Features Overview

### Transaction Management
- Submit remittance requests (cash-in)
- Submit cash-out requests
- Track request status (pending, approved, rejected)
- Generate QR codes for transactions
- View transaction history

### Financial Reporting
- Calculate total cash balance
- View cash-in totals
- View cash-out totals
- Filter by date range
- Statistical summaries

### Security
- Password hashing
- SQL injection prevention (prepared statements)
- XSS protection (input sanitization)
- Session-based authentication
- Role-based access control

## Browser Support
- Chrome (recommended)
- Firefox
- Edge
- Safari

## Troubleshooting

### Cannot connect to database
- Ensure MySQL is running in XAMPP
- Check database credentials in `php/db.php`
- Verify database exists and tables are created

### Login not working
- Clear browser cookies/cache
- Check if database was properly imported
- Verify user records exist in users table

### Pages not loading
- Ensure Apache is running in XAMPP
- Check file paths are correct
- Verify PHP is enabled

## Future Enhancements
- Export to PDF/Excel
- Email notifications
- Advanced filtering options
- Bulk operations
- Mobile app
- Dashboard analytics
- Automated reports

## License
This project is open source and available for educational purposes.

## Support
For issues or questions, please check the documentation or contact the administrator.
