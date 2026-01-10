# Database Website - Financial Transaction Management System

A web-based financial transaction management system built with HTML, CSS, JavaScript, and PHP. This application allows users to manage remittances (cash in), cash outs, and transaction requests with admin approval workflows.

## Project Overview

This is a full-stack web application designed for managing financial transactions with role-based access control:
- **Users**: Can submit requests for cash-in (remittances) and cash-out transactions
- **Admins**: Can approve/reject requests, view all transactions, and manage system data

The system uses MySQL database with session-based authentication and features QR code generation for transactions.

---

## Project Structure

### Root Files

| File | Description |
|------|-------------|
| `index.html` | Login page - entry point for the application |
| `signup.html` | User registration form |
| `home.html` | Main page for regular users (after login) |
| `main.html` | Admin dashboard/control panel |
| `admin_settings.html` | Admin settings and configuration page |
| `user.html` | User profile/account page |
| `history.html` | Transaction history view page |
| `transaction_view.html` | Detailed transaction view page |
| `style.css` | Main stylesheet for all pages |
| `style.css.bak` | Backup of original stylesheet |
| `login.js` | JavaScript for login form functionality |
| `signup.js` | JavaScript for signup form functionality |
| `script.js` | Main JavaScript for admin dashboard and core features |
| `qrcode.min.js` | QR code generation library (external) |
| `sample_data.sql` | Sample database data for testing |
| `schema.sql` | Database schema and table structure |
| `test_connections.php` | PHP file for testing database connections |

### PHP Directory (`php/`)

Backend API endpoints and utility functions:

#### Authentication & Session
| File | Purpose |
|------|---------|
| `login.php` | Authenticates user credentials and creates session |
| `register.php` | Registers new users in the system |
| `logout.php` | Destroys user session and logs out |
| `check_session.php` | Verifies if user is logged in and returns session data |
| `create_admin.php` | Creates new admin user (admin-only) |
| `make_admin.php` | Promotes regular user to admin role |
| `revoke_admin.php` | Removes admin privileges from user |

#### Database Setup & Management
| File | Purpose |
|------|---------|
| `db.php` | Database connection configuration and mysqli initialization |
| `setup_db.php` | Initial database setup script |
| `check_table.php` | Verifies if database tables exist |
| `clear_all_data.php` | Clears all data from tables (admin-only) |
| `update_tables.php` | Updates table structures |
| `setup_requests.php` | Sets up the requests table structure |

#### User Management
| File | Purpose |
|------|---------|
| `add_user.php` | Adds a new user to database |
| `get_user.php` | Retrieves specific user information |
| `get_all_users.php` | Retrieves all users from database |
| `test_users.php` | Test script for user management functions |

#### Remittance Management (Cash In)
| File | Purpose |
|------|---------|
| `add_remittance.php` | Creates new remittance/cash-in record |
| `get_remittance.php` | Retrieves remittance data |
| `test_remittance.php` | Test script for remittance functions |

#### Cash Out Management
| File | Purpose |
|------|---------|
| `add_cash_out.php` | Creates new cash-out record |
| `get_cash_out.php` | Retrieves cash-out data |
| `test_cash_outs.php` | Test script for cash-out functions |

#### Request Management (User Requests)
| File | Purpose |
|------|---------|
| `add_request.php` | Creates new user request (pending approval) |
| `get_user_requests.php` | Retrieves requests for a specific user |
| `get_pending_requests.php` | Retrieves all pending requests (admin view) |
| `approve_request.php` | Approves a pending request (admin-only) |
| `cancel_request.php` | Cancels a pending request |
| `setup_requests.php` | Sets up requests table |

#### Transaction & Financial Data
| File | Purpose |
|------|---------|
| `get_transactions.php` | Retrieves transaction history |
| `get_user_requests.php` | Gets requests specific to user |
| `get_transaction_details.php` | Gets detailed information about a transaction |
| `get_total_cash.php` | Calculates and returns total cash (in, out, balance) |
| `view_all_records.php` | Admin view for all records in system |

#### Testing & Debugging
| File | Purpose |
|------|---------|
| `test.php` | General testing script |
| `test_db.php` | Database connection test |
| `test_data.php` | Test data generation |
| `test_connections.php` | Connection testing utility |
| `debug.php` | General debugging script |
| `debug_all.php` | Comprehensive debugging script |
| `debug_request.php` | Debug script for request operations |

### Image Directory (`img/`)

Contains image assets used throughout the application (logos, icons, etc.)

---

## Database Schema

### Tables

#### `users`
Stores user account information
```
- id: Primary key (auto-increment)
- name: User's full name
- email: User's email (unique)
- password: Hashed password
- role: User role ('user' or 'admin')
- created_at: Account creation timestamp
```

#### `remittances`
Stores cash-in/money received transactions
```
- id: Primary key (auto-increment)
- name: Remittance sender name
- amount: Transaction amount (decimal)
- description: Transaction details
- date: Transaction date
- added_by: User ID who added it (foreign key)
- qr_code_url: QR code for transaction
- created_at: Record creation timestamp
```

#### `cash_out`
Stores cash-out/money distributed transactions
```
- id: Primary key (auto-increment)
- name: Recipient name
- amount: Transaction amount (decimal)
- description: Transaction details
- date: Transaction date
- added_by: User ID who added it (foreign key)
- qr_code_url: QR code for transaction
- created_at: Record creation timestamp
```

#### `requests`
Stores user-submitted transaction requests (pending admin approval)
```
- id: Primary key (auto-increment)
- user_id: User who submitted request (foreign key)
- type: Request type ('remittance' or 'cash_out')
- name: Transaction name/description
- amount: Requested amount (decimal)
- description: Additional details
- date: Request date
- status: Request status ('pending', 'approved', 'rejected')
- transaction_id: Link to approved transaction
- created_at: Request creation timestamp
- approved_at: Approval timestamp (nullable)
```

---

## How to Use

### Initial Setup

1. **Database Setup**:
   - Ensure MySQL is running
   - Run `schema.sql` to create database and tables:
     ```bash
     mysql -u root -p < schema.sql
     ```
   - Optionally load sample data:
     ```bash
     mysql -u root -p simple_site < sample_data.sql
     ```

2. **Web Server**:
   - Place project in your web server's document root (e.g., XAMPP's `htdocs`)
   - Start Apache and MySQL services

3. **Configure Database Connection**:
   - Edit `php/db.php` if needed to match your MySQL credentials

### User Workflow

1. **Sign Up**: Create account via `signup.html`
2. **Login**: Access `index.html` with email and password
3. **Dashboard** (users): View home page, access transaction history
4. **Submit Request**: Request new cash-in or cash-out transactions
5. **View Status**: Check request approval status in history

### Admin Workflow

1. **Login**: Login with admin credentials
2. **Admin Panel**: Access `main.html` (admin dashboard)
3. **Review Requests**: View pending user requests
4. **Approve/Reject**: Process pending requests
5. **Add Transactions**: Directly add remittances/cash-outs
6. **View Reports**: Check total cash, transaction history, all records
7. **Manage Users**: Create admins, manage user accounts via admin settings

---

## Key Features

- ✅ User authentication with session management
- ✅ Role-based access control (User/Admin)
- ✅ Request approval workflow
- ✅ Transaction history tracking
- ✅ QR code generation for transactions
- ✅ Financial reporting (totals, balances)
- ✅ User registration and account management
- ✅ Admin control panel with data management

---

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP 7+
- **Database**: MySQL 5.7+
- **Web Server**: Apache (XAMPP)
- **Libraries**: QR Code (qrcode.min.js), jQuery (implied)

---

## File Naming Conventions

- **`.html` files**: User-facing pages
- **`.js` files**: Client-side JavaScript (login.js, signup.js, script.js)
- **`.css` files**: Stylesheets
- **`.php` files**: Backend API and server-side logic
- **`.sql` files**: Database scripts
- **`test_*.php`**: Testing and debugging utilities
- **`debug_*.php`**: Debugging specific features

---

## Important Notes

⚠️ **Security**:
- Default admin password should be changed immediately
- Passwords should be properly hashed (bcrypt recommended)
- Implement CSRF protection
- Validate all user inputs
- Use prepared statements to prevent SQL injection

⚠️ **Development**:
- Some debug and test files should be removed or restricted in production
- Error display is enabled for development (disable in production)
- Session handling should be reviewed for security

---

## Running Tests

Test files are provided for various components:
- `php/test_db.php` - Test database connection
- `php/test_users.php` - Test user operations
- `php/test_data.php` - Test data generation
- `php/test_connections.php` - Test all connections

Access these files directly through the web server (if accessible) or review the code.

---

## License

This project is a database/financial management system. Ensure proper authorization and compliance with local regulations when handling financial data.
