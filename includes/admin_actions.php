<?php
require_once __DIR__ . '/../config/db.php';
session_start();

// Ensure Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// 1. Add Room
if (isset($_POST['add_room'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $capacity = intval($_POST['capacity']);
    $floor = intval($_POST['floor']);
    
    // Facilities
    $has_projector = isset($_POST['has_projector']) ? 1 : 0;
    $has_hdmi = isset($_POST['has_hdmi']) ? 1 : 0;
    $has_ac = isset($_POST['has_ac']) ? 1 : 0;
    $has_sound = isset($_POST['has_sound']) ? 1 : 0;
    $has_whiteboard = isset($_POST['has_whiteboard']) ? 1 : 0;
    $custom_facilities = $conn->real_escape_string($_POST['custom_facilities']);

    // Handle Image Upload
    $image_path = NULL;
    if (isset($_FILES['room_image']) && $_FILES['room_image']['error'] == 0) {
        $target_dir = "../assets/img/rooms/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_ext = strtolower(pathinfo($_FILES["room_image"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_ext;
        $target_file = $target_dir . $new_filename;
        
        // Allow certain file formats
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($file_ext, $allowed)) {
            if (move_uploaded_file($_FILES["room_image"]["tmp_name"], $target_file)) {
                $image_path = "assets/img/rooms/" . $new_filename;
            }
        }
    }

    $sql = "INSERT INTO rooms (name, capacity, floor, has_projector, has_hdmi, has_ac, has_sound, has_whiteboard, custom_facilities, image) 
            VALUES ('$name', $capacity, $floor, $has_projector, $has_hdmi, $has_ac, $has_sound, $has_whiteboard, '$custom_facilities', '$image_path')";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../admin_dashboard.php?success=room_added");
    } else {
        header("Location: ../admin_dashboard.php?error=db_error");
    }
    exit();
}

// 2. Approve Booking
if (isset($_GET['approve_booking'])) {
    $id = intval($_GET['approve_booking']);
    $conn->query("UPDATE bookings SET status='approved' WHERE id=$id");
    header("Location: ../admin_dashboard.php?success=approved");
    header("Location: ../admin_dashboard.php?success=approved");
    exit();
}

// 7. Reject Booking (Soft Delete / Status Change)
if (isset($_GET['reject_booking'])) {
    $id = intval($_GET['reject_booking']);
    // Update status to rejected and ensure viewed=0 so user sees it
    $conn->query("UPDATE bookings SET status='rejected', user_viewed=0 WHERE id=$id");
    header("Location: ../admin_dashboard.php?success=rejected");
    exit();
}

// 3. Delete Booking (Hard Delete)
if (isset($_GET['delete_booking'])) {
    $id = intval($_GET['delete_booking']);
    $conn->query("DELETE FROM bookings WHERE id=$id");
    header("Location: ../admin_dashboard.php?success=deleted");
    exit();
}

// 4. Delete Room
if (isset($_GET['delete_room'])) {
    $id = intval($_GET['delete_room']);
    
    // Delete associated bookings & reports first to avoid FK errors
    $conn->query("DELETE FROM reports WHERE room_id=$id");
    $conn->query("DELETE FROM bookings WHERE room_id=$id");
    
    // Delete the room
    if ($conn->query("DELETE FROM rooms WHERE id=$id") === TRUE) {
        header("Location: ../admin_dashboard.php?success=room_deleted");
    } else {
        header("Location: ../admin_dashboard.php?error=delete_failed");
    }
    exit();
}

// 5. Update Room
if (isset($_POST['update_room'])) {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $capacity = intval($_POST['capacity']);
    $floor = intval($_POST['floor']);
    
    $has_projector = isset($_POST['has_projector']) ? 1 : 0;
    $has_hdmi = isset($_POST['has_hdmi']) ? 1 : 0;
    $has_ac = isset($_POST['has_ac']) ? 1 : 0;
    $has_sound = isset($_POST['has_sound']) ? 1 : 0;
    $has_whiteboard = isset($_POST['has_whiteboard']) ? 1 : 0;
    $custom_facilities = $conn->real_escape_string($_POST['custom_facilities']);

    // Image logic
    $image_sql = "";
    if (isset($_FILES['room_image']) && $_FILES['room_image']['error'] == 0) {
        $target_dir = "../assets/img/rooms/";
        $file_ext = strtolower(pathinfo($_FILES["room_image"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_ext;
        $target_file = $target_dir . $new_filename;
        if (move_uploaded_file($_FILES["room_image"]["tmp_name"], $target_file)) {
            $image_path = "assets/img/rooms/" . $new_filename;
            $image_sql = ", image='$image_path'";
        }
    }

    $sql = "UPDATE rooms SET 
            name='$name', capacity=$capacity, floor=$floor, 
            has_projector=$has_projector, has_hdmi=$has_hdmi, has_ac=$has_ac, 
            has_sound=$has_sound, has_whiteboard=$has_whiteboard, 
            custom_facilities='$custom_facilities' $image_sql 
            WHERE id=$id";
            
    $conn->query($sql);
    header("Location: ../admin_dashboard.php?success=room_updated");
    exit();
}

// 6. Update Booking
if (isset($_POST['update_booking'])) {
    $id = intval($_POST['id']);
    $room_id = intval($_POST['room_id']);
    $booking_date = $conn->real_escape_string($_POST['booking_date']);
    $start_time = $conn->real_escape_string($_POST['start_time']);
    $end_time = $conn->real_escape_string($_POST['end_time']);
    $status = $conn->real_escape_string($_POST['status']);
    $purpose = $conn->real_escape_string($_POST['purpose']);

    $sql = "UPDATE bookings SET 
            room_id=$room_id, booking_date='$booking_date', 
            start_time='$start_time', end_time='$end_time', 
            status='$status', purpose='$purpose' 
            WHERE id=$id";

    $conn->query($sql);
    header("Location: ../admin_dashboard.php?success=booking_updated");
    exit();
}
?>
