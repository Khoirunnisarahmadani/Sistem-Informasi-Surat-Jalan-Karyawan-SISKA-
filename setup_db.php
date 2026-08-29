<?php
/**
 * Database Setup Script for SISKA (Simplified User version)
 * Run this script to create db_siska and populate sample data.
 */

$host = 'localhost';
$user = 'root';
$pass = '';

echo "=== SISKA DATABASE INITIALIZATION ===\n";

// 1. Connect to MySQL
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error . "\n");
}
echo "Connected successfully to MySQL.\n";

// 2. Create Database
$sql = "CREATE DATABASE IF NOT EXISTS db_siska DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci";
if ($conn->query($sql) === TRUE) {
    echo "Database 'db_siska' checked/created successfully.\n";
} else {
    die("Error creating database: " . $conn->error . "\n");
}

// 3. Select Database
$conn->select_db('db_siska');

// 4. Drop Tables (In reverse order of foreign keys if any, or simple drops)
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$tables = ['tp_security', 'tp_permit_letter', 'tm_user', 'tm_role', 'tm_menu', 'tm_room', 'tm_departement'];
foreach ($tables as $table) {
    $conn->query("DROP TABLE IF EXISTS $table");
    echo "Dropped table '$table' if it existed.\n";
}
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

// 5. Create Tables
// tm_departement
$sql = "CREATE TABLE tm_departement (
    id INT AUTO_INCREMENT PRIMARY KEY,
    departement_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB";
if ($conn->query($sql) === TRUE) echo "Table 'tm_departement' created.\n";

// tm_menu
$sql = "CREATE TABLE tm_menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_name VARCHAR(100) NOT NULL,
    url VARCHAR(100) NOT NULL,
    icon VARCHAR(50) NOT NULL,
    is_header TINYINT(1) DEFAULT 0
) ENGINE=InnoDB";
if ($conn->query($sql) === TRUE) echo "Table 'tm_menu' created.\n";

// tm_role
$sql = "CREATE TABLE tm_role (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL,
    menu_id VARCHAR(255) NOT NULL
) ENGINE=InnoDB";
if ($conn->query($sql) === TRUE) echo "Table 'tm_role' created.\n";

// tm_user (Simplified version: register, nama, dept, div, mess, kamar)
$sql = "CREATE TABLE tm_user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    user_name VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    employee_id VARCHAR(50) DEFAULT NULL UNIQUE,
    departement_id INT,
    division VARCHAR(100) DEFAULT NULL,
    mess VARCHAR(100) DEFAULT NULL,
    room VARCHAR(100) DEFAULT NULL,
    role_id INT NOT NULL,
    path_pass_photo VARCHAR(255) DEFAULT 'assets/img/default-photo.png',
    FOREIGN KEY (departement_id) REFERENCES tm_departement(id) ON DELETE SET NULL,
    FOREIGN KEY (role_id) REFERENCES tm_role(id)
) ENGINE=InnoDB";
if ($conn->query($sql) === TRUE) echo "Table 'tm_user' created.\n";

// tp_permit_letter (Alur stay permit & exit permit terintegrasi)
$sql = "CREATE TABLE tp_permit_letter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(50) NOT NULL,
    holiday_info VARCHAR(150) NOT NULL,
    stay_duration INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    stay_address TEXT NOT NULL,
    destination_area VARCHAR(150),
    leave_reason VARCHAR(150),
    parent_name VARCHAR(100),
    parent_relation VARCHAR(50),
    is_verification TINYINT(1) DEFAULT 0,
    is_approval TINYINT(1) DEFAULT 0,
    path_sign_parent VARCHAR(255) DEFAULT NULL,
    is_present TINYINT(1) DEFAULT 0,
    actual_return_time DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES tm_user(employee_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB";
if ($conn->query($sql) === TRUE) echo "Table 'tp_permit_letter' created.\n";

// 6. Insert Sample Data
// Departments (HRD & GA, IT Complex, Production, QC, Security)
$conn->query("INSERT INTO tm_departement (departement_name) VALUES ('HRD & GA'), ('IT Complex'), ('Production (Spc 10 / B)'), ('QC'), ('Security')");
echo "Inserted sample departments.\n";

// Menus
$conn->query("INSERT INTO tm_menu (menu_name, url, icon, is_header) VALUES 
('Dashboard', 'dashboard', 'fa-tachometer-alt', 0),
('Pengajuan Surat Jalan', 'permit', 'fa-file-signature', 0),
('Laporan Surat', 'report', 'fa-file-alt', 0),
('Master User', 'master/user', 'fa-users', 0)");
echo "Inserted sample menus.\n";

// Roles
$conn->query("INSERT INTO tm_role (role_name, menu_id) VALUES 
('Admin (Personalia)', '1,2,3,4'),
('Pengelola Mess', '1,2,3'),
('Karyawan', '1,2')");
echo "Inserted sample roles.\n";

// Passwords hashing
$pass_admin = password_hash('admin', PASSWORD_DEFAULT);
$pass_pengelola = password_hash('pengelola', PASSWORD_DEFAULT);
$pass_karyawan = password_hash('karyawan', PASSWORD_DEFAULT);

// Users (Simplified columns: full_name, user_name, password, employee_id, departement_id, division, mess, room, role_id)
$conn->query("INSERT INTO tm_user (full_name, user_name, password, employee_id, departement_id, division, mess, room, role_id) VALUES 
('HRD Personalia Admin', 'admin', '$pass_admin', NULL, 1, NULL, NULL, NULL, 1),
('Ida Widyastuti', 'pengelola', '$pass_pengelola', NULL, 1, NULL, NULL, NULL, 2),
('Lucianah', 'karyawan', '$pass_karyawan', '809767', 3, 'Spinning 10', 'Mess A', 'Kamar 01', 3)");
echo "Inserted sample users.\n";

echo "=== INITIALIZATION COMPLETE ===\n";
$conn->close();
?>
