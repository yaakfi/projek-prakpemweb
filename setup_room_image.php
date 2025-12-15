<?php
require 'config/db.php';

// Add 'image' to rooms table
$sql = "SHOW COLUMNS FROM rooms LIKE 'image'";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    // varchar 255 to store filename/path
    $conn->query("ALTER TABLE rooms ADD COLUMN image VARCHAR(255) DEFAULT NULL");
    echo "Added image column to rooms.<br>";
}

echo "Migration Complete.";
?>
