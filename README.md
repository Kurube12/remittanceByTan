# Student Attendance Management System

A complete web-based attendance management system built with HTML, CSS, JavaScript, and PHP.

## Features

### Authentication
- Secure login system with role-based access (Admin, Teacher, Student)
- Session management
- Password hashing

### Admin Features
- Manage students (add, view, edit)
- Manage teachers (add, view, edit)
- Manage classes/courses
- Enroll students in classes
- View comprehensive reports
- Full system oversight

### Teacher Features
- Mark attendance for enrolled classes
- View class rosters
- Generate attendance reports
- Track student attendance patterns

### Student Features
- View personal attendance records
- Check attendance statistics
- View enrolled classes
- Access attendance history

## Installation

### Prerequisites
- XAMPP (or similar PHP/MySQL environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Steps

1. **Copy Files**
   - Place all files in `C:\xampp\htdocs\attendance-management\`

2. **Create Database**
   - Start XAMPP (Apache and MySQL)
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the `database.sql` file to create the database and tables

3. **Configure Database Connection**
   - Open `config/database.php`
   - Update database credentials if needed (default uses XAMPP defaults)

4. **Access the System**
   - Open browser and go to: `http://localhost/attendance-management/`
   - Or directly: `http://localhost/attendance-management/login.php`

## Default Login Credentials

### Admin Account
- Username: `admin`
- Password: `admin123`

### Teacher Account
- Username: `teacher1`
- Password: `admin123`

### Student Accounts
- Username: `student1` / Password: `admin123`
- Username: `student2` / Password: `admin123`

## File Structure

```
attendance-management/
├── config/
│   ├── database.php       # Database configuration
│   └── session.php        # Session management
├── includes/
│   ├── functions.php      # Helper functions
│   ├── header.php         # Header template
│   └── footer.php         # Footer template
├── css/
│   └── style.css          # Styling
├── js/
│   └── main.js            # JavaScript functionality
├── login.php              # Login page
├── dashboard.php          # Main dashboard
├── students.php           # Student management
├── teachers.php           # Teacher management
├── classes.php            # Class management
├── mark-attendance.php    # Attendance marking
├── reports.php            # Attendance reports
├── my-attendance.php      # Student attendance view
├── my-classes.php         # Class listing
├── manage-enrollment.php  # Student enrollment
└── database.sql           # Database schema
```

## Database Schema

### Tables
- **users** - User authentication and roles
- **students** - Student information
- **teachers** - Teacher information
- **classes** - Course/class information
- **enrollments** - Student-class relationships
- **class_sessions** - Individual class sessions
- **attendance** - Attendance records

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (ES6)
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Server**: Apache (XAMPP)

## Features Overview

### Attendance Marking
- Select class and date
- Mark status: Present, Absent, Late, Excused
- Add notes for individual students
- Bulk operations (Mark all present/absent)

### Reporting
- Filter by date range
- Filter by class
- Export capabilities
- Statistical summaries

### Security
- Password hashing (bcrypt)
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
- Check database credentials in `config/database.php`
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
- Biometric integration
- Mobile app
- Advanced analytics
- Bulk import/export
- QR code attendance

## License
This project is open source and available for educational purposes.

## Support
For issues or questions, please check the documentation or contact the administrator.
