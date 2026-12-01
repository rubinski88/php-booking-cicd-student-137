CREATE DATABASE IF NOT EXISTS booking_ci_test CHARACTER SET utf8mb4;
CREATE USER IF NOT EXISTS 'booking_ci_test'@'localhost' IDENTIFIED BY 'booking-ci-only';
GRANT SELECT, INSERT ON booking_ci_test.* TO 'booking_ci_test'@'localhost';
