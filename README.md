CSV Import CLI
A PHP command-line application to import customers from a CSV file into a MySQL database, built with Symfony Console, Monolog, and League CSV.

Project Structure
CLI_app/
├── Command/
│   └── ImportCommand.php       # Symfony Console command (csv:import)
├── Services/
│   ├── CsvReader.php           # CSV file reader (League CSV)
│   ├── CustomerImporter.php    # Import logic (insert/skip duplicates)
│   └── Database.php            # PDO MySQL connection
├── vendor/                     # Composer dependencies
├── composer.json
├── composer.lock
├── customers.csv               # Sample CSV input file
├── import.log                  # Generated log file (auto-created)
└── import.php                  # CLI entry point

Requirements

PHP 8.1+
Composer
MySQL / MariaDB

# Install dependencies
composer install

🗄️ Database Setup
Create the database and table before running the import:
CREATE DATABASE IF NOT EXISTS cli_app;

USE cli_app;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    company VARCHAR(150),
    city VARCHAR(100),
    country VARCHAR(100),
    phone1 VARCHAR(30),
    phone2 VARCHAR(30),
    email VARCHAR(150) UNIQUE,
    subscription_date DATE,
    website VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_country (country),
    INDEX idx_email (email),
    INDEX idx_customer_id (customer_id)
);

Configure your database credentials in Services/Database.php.

🚀 Usage
bashphp import.php csv:import <path-to-csv>
Example:
bashphp import.php csv:import customers.csv
Expected output:
Imported: 42
Skipped: 3
Execution time: 0.387s

Logging
All import activity is logged to import.log at the root of the project (auto-created on first run). The logger uses Monolog (PSR-3 compliant).