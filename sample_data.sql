-- Sample data for simple_site (fake/test data)
-- Load this after running `schema.sql`

SET FOREIGN_KEY_CHECKS = 0;
USE `simple_site`;

-- Clear tables (safe to re-run)
TRUNCATE TABLE `remittances`;
TRUNCATE TABLE `cash_out`;
TRUNCATE TABLE `requests`;
TRUNCATE TABLE `users`;

-- Insert sample users (passwords left empty for safety; use `php/create_admin.php` to create admin credentials)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Site Admin', 'admin@example.com', '', 'admin', NOW()),
(2, 'Cashier One', 'cashier1@example.com', '', 'user', NOW()),
(3, 'Regular User A', 'usera@example.com', '', 'user', NOW()),
(4, 'Regular User B', 'userb@example.com', '', 'user', NOW());

-- Insert sample remittances (cash in)
INSERT INTO `remittances` (`id`, `name`, `amount`, `description`, `date`, `added_by`, `qr_code_url`, `created_at`) VALUES
(1, 'Customer Alpha', 5000.00, 'Initial deposit', '2025-12-01', 1, 'transaction_view.html?type=remittance&id=1', '2025-12-01 09:10:00'),
(2, 'Customer Beta', 1200.50, 'Invoice payment', '2025-12-03', 2, 'transaction_view.html?type=remittance&id=2', '2025-12-03 11:20:00'),
(3, 'Customer Gamma', 250.75, 'Service fee', '2025-12-05', 1, 'transaction_view.html?type=remittance&id=3', '2025-12-05 14:05:00');

-- Insert sample cash_outs
INSERT INTO `cash_out` (`id`, `name`, `amount`, `description`, `date`, `added_by`, `qr_code_url`, `created_at`) VALUES
(1, 'Vendor One', 300.00, 'Supply payment', '2025-12-02', 2, 'transaction_view.html?type=cashout&id=1', '2025-12-02 10:00:00'),
(2, 'Vendor Two', 150.00, 'Reimburse', '2025-12-04', 2, 'transaction_view.html?type=cashout&id=2', '2025-12-04 13:30:00');

-- Insert sample pending requests (user-submitted)
INSERT INTO `requests` (`id`, `user_id`, `type`, `name`, `amount`, `description`, `date`, `status`, `transaction_id`, `created_at`) VALUES
(1, 3, 'remittance', 'Customer Alpha', 350.00, 'Top-up for order #123', '2025-12-06', 'pending', NULL, '2025-12-06 09:00:00'),
(2, 4, 'cashout', 'Customer Beta', 200.00, 'Cash out for supplies', '2025-12-06', 'pending', NULL, '2025-12-06 09:15:00');

SET FOREIGN_KEY_CHECKS = 1;

-- Notes:
-- - Passwords are intentionally left blank so you can create/seed credentials using the app (`php/create_admin.php`) or by registering through the UI.
-- - To import: run `mysql -u root -p < schema.sql` then `mysql -u root -p < sample_data.sql` (or use phpMyAdmin).
-- - The `qr_code_url` fields are sample relative URLs; the application normally updates these after insert.

-- End of sample data
