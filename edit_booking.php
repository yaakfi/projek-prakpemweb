<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM bookings WHERE id=$id");
if ($result->num_rows == 0) die("Booking not found");
$booking = $result->fetch_assoc();

// Fetch all rooms for dropdown
$rooms = $conn->query("SELECT * FROM rooms ORDER BY name");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BookingF - Edit Booking</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .admin-section {
            background: rgba(0,0,0,0.85);
            border: 2px solid var(--p5-blue);
            padding: 30px;
            margin: 50px auto;
            max-width: 600px;
            transform: skew(-1deg);
        }
        .admin-input { width: 100%; background: #222; border: 1px solid #555; padding: 10px; color: white; margin-bottom: 15px; }
        label { color: var(--p5-blue); font-family: 'Oswald'; display: block; margin-bottom: 5px; }
        /* SCROLL FIX */
        body { overflow-y: auto !important; }
    </style>
</head>
<body>
    <canvas id="bgCanvas"></canvas>
    <div class="halftone-overlay"></div>
    
    <div class="dashboard-container">
        <div class="admin-section">
            <h2 style="color: var(--p5-white);">BOOKING <span style="color: var(--p5-red);">F</span> // EDIT #<?php echo $booking['id']; ?></h2>
            
            <form action="includes/admin_actions.php" method="POST">
                <input type="hidden" name="update_booking" value="1">
                <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                
                <label>Room</label>
                <select name="room_id" class="admin-input">
                    <?php while($r = $rooms->fetch_assoc()): ?>
                        <option value="<?php echo $r['id']; ?>" <?php if($r['id'] == $booking['room_id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($r['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                
                <label>Date</label>
                <input type="date" name="booking_date" class="admin-input" value="<?php echo $booking['booking_date']; ?>" required>
                
                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>Start Time</label>
                        <input type="time" name="start_time" class="admin-input" value="<?php echo $booking['start_time']; ?>" required>
                    </div>
                    <div style="flex:1;">
                        <label>End Time</label>
                        <input type="time" name="end_time" class="admin-input" value="<?php echo $booking['end_time']; ?>" required>
                    </div>
                </div>

                <label>Status</label>
                <select name="status" class="admin-input">
                    <option value="pending" <?php if($booking['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                    <option value="approved" <?php if($booking['status'] == 'approved') echo 'selected'; ?>>Approved</option>
                    <option value="rejected" <?php if($booking['status'] == 'rejected') echo 'selected'; ?>>Rejected</option>
                </select>
                
                <label>Purpose</label>
                <input type="text" name="purpose" class="admin-input" value="<?php echo htmlspecialchars($booking['purpose']); ?>" required>

                <div style="margin-top: 20px; display: flex; justify-content: space-between;">
                    <a href="admin_dashboard.php" class="btn-cancel">CANCEL</a>
                    <button type="submit" class="p5-button" style="background: var(--p5-blue); border-color: var(--p5-blue);">SAVE CHANGES</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
