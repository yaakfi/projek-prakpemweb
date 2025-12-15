<?php
require 'config/db.php';

$sql = "SELECT id, name, floor FROM rooms";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " - Name: " . $row["name"]. " - Floor: " . $row["floor"]. "<br>";
    }
} else {
    echo "0 results";
}
?>
