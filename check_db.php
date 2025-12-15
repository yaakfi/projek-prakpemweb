<?php
require 'config/db.php';
$id = 1;
$sql = "SELECT * FROM bookings WHERE room_id = $id";
$result = $conn->query($sql);
echo "Total Bookings for Room $id: " . $result->num_rows . "<br>";
while($row = $result->fetch_assoc()) {
    echo "Date: " . $row['booking_date'] . " | Start: " . $row['start_time'] . "<br>";
}

echo "<hr>";
echo "All Rooms:<br>";
$r = $conn->query("SELECT * FROM rooms");
while($row = $r->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Name: " . $row['name'] . "<br>";
}
?>
