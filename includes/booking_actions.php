<?php
require_once __DIR__ . '/../config/db.php';

// Fetch all rooms
function getRooms($conn) {
    $sql = "SELECT * FROM rooms ORDER BY floor ASC, name ASC";
    $result = $conn->query($sql);
    return $result;
}

// Fetch bookings for a specific user
function getUserBookings($conn, $user_id) {
    $sql = "SELECT b.*, r.name as room_name, r.floor, r.capacity 
            FROM bookings b 
            JOIN rooms r ON b.room_id = r.id 
            WHERE b.user_id = ? 
            ORDER BY b.booking_date ASC, b.start_time ASC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}



// Handle Booking Submission
if (isset($_POST['book_room'])) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.php?error=not_logged_in");
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $room_id = intval($_POST['room_id']);
    $date = $conn->real_escape_string($_POST['booking_date']);
    $start = $conn->real_escape_string($_POST['start_time']);
    $end = $conn->real_escape_string($_POST['end_time']);
    $purpose = $conn->real_escape_string($_POST['purpose']);

    // Determine redirect URL
    $redirect_base = (isset($_POST['redirect_to']) && $_POST['redirect_to'] == 'booking') 
                     ? "../booking.php?room_id=$room_id&date=$date&" 
                     : "../dashboard.php?";

    // Simple Validation: End time must be after start time
    if ($start >= $end) {
        header("Location: " . $redirect_base . "error=invalid_time");
        exit();
    }

    // Check for overlaps
    $check_sql = "SELECT * FROM bookings 
                  WHERE room_id = $room_id 
                  AND booking_date = '$date' 
                  AND (
                      (start_time < '$end' AND end_time > '$start')
                  )";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        header("Location: " . $redirect_base . "error=overlap");
        exit();
    }

    $sql = "INSERT INTO bookings (user_id, room_id, booking_date, start_time, end_time, purpose) 
            VALUES ('$user_id', '$room_id', '$date', '$start', '$end', '$purpose')";

    if ($conn->query($sql) === TRUE) {
        header("Location: " . $redirect_base . "success=booked");
    } else {
        header("Location: " . $redirect_base . "error=db_error");
    }
    exit();
}

// Handle AJAX Schedule Request
if (isset($_GET['action']) && $_GET['action'] == 'get_schedule') {
    $room_id = intval($_GET['room_id']);
    $date = $conn->real_escape_string($_GET['date']);

    // Join with users table to get username
    $sql = "SELECT b.*, u.username 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            WHERE b.room_id = $room_id 
            AND b.booking_date >= '$date' 
            ORDER BY b.booking_date ASC, b.start_time ASC LIMIT 10";
            
    $result = $conn->query($sql);

    $bookings = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($bookings);
    exit();
}
?>
