<?php
require 'config/db.php';

// Add 'user_viewed' to bookings table
$sql = "SHOW COLUMNS FROM bookings LIKE 'user_viewed'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE bookings ADD COLUMN user_viewed TINYINT(1) DEFAULT 0");
    echo "Added user_viewed column to bookings.<br>";
}

echo "Migration Complete.";
?>
