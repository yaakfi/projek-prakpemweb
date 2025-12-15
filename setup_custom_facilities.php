<?php
require 'config/db.php';

// Add 'custom_facilities' to rooms table
$sql = "SHOW COLUMNS FROM rooms LIKE 'custom_facilities'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE rooms ADD COLUMN custom_facilities TEXT DEFAULT NULL");
    echo "Added custom_facilities column to rooms.<br>";
}

echo "Migration Complete.";
?>
