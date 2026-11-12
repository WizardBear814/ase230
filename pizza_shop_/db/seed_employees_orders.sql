-- Sample data for the employees and orders demos.
-- Run AFTER pizza_shop.sql has been imported (phpMyAdmin > pizza_shop > Import).
--
-- Demo logins (passwords are stored as bcrypt hashes, never as plain text):
--   alice  / pizza123
--   marco  / pepperoni
--   sam    / margherita

INSERT INTO `employees` (`employee_id`, `user_name`, `password`) VALUES
(1, 'alice', '$2y$10$mP21yLYe8M.EEM/wd7B1oOqIubi5iuSJmI9YAl.l8EhTh9QoCPb3K'),
(2, 'marco', '$2y$10$Pwh48t2f/yfZqZVxB6O0uerl90FY8RVRbTcWWAwtsJ.EboxtgnaXW'),
(3, 'sam',   '$2y$10$tea37KNbkQuTep3yV/9eS.0JucudjG.UyveidUiXc54R7IsGv4s/C');

INSERT INTO `orders` (`customer_id`, `employee_id`, `total_price`, `created_at`, `deliver_date_time`) VALUES
(1, 1, 24.50, '2025-11-10 17:05:00', '2025-11-10 17:45:00'),
(2, 1, 18.00, '2025-11-10 18:12:00', '2025-11-10 18:50:00'),
(4, 2, 42.75, '2025-11-10 19:30:00', NULL),
(5, 2, 12.99, '2025-11-11 11:15:00', '2025-11-11 11:55:00'),
(1, 3, 31.20, '2025-11-11 12:40:00', NULL),
(7, 3,  9.50, '2025-11-11 13:02:00', NULL);
