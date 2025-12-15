<?php
require 'config/db.php';

// 1. Add 'role' to users table
$sql = "SHOW COLUMNS FROM users LIKE 'role'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN role ENUM('user', 'admin') DEFAULT 'user'");
    echo "Added role column to users.<br>";
}

// 2. Add 'status' to bookings table
$sql = "SHOW COLUMNS FROM bookings LIKE 'status'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE bookings ADD COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'");
    echo "Added status column to bookings.<br>";
}

// 3. Create Admin User
$username = 'admin';
$password = '123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$email = 'admin@admin.com';

// Check if admin exists
$result = $conn->query("SELECT * FROM users WHERE username = '$username'");
if ($result->num_rows == 0) {
    $sql = "INSERT INTO users (username, password, email, role) VALUES ('$username', '$hashed_password', '$email', 'admin')";
    if ($conn->query($sql) === TRUE) {
        echo "Admin user created (Pass: 123).<br>";
    } else {
        echo "Error creating admin: " . $conn->error . "<br>";
    }
} else {
    // Ensure existing admin is actually admin role
    $conn->query("UPDATE users SET role='admin' WHERE username='$username'");
    echo "Admin user exists. Updated role to admin.<br>";
}

echo "Migration Complete.";
?>
