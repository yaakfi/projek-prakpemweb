<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch User's Bookings
// Show: Pending, Approved, OR (Rejected AND Not Viewed Yet)
$sql = "SELECT b.*, r.name as room_name 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.id 
        WHERE b.user_id = $user_id 
        AND (b.status != 'rejected' OR b.user_viewed = 0)
        ORDER BY b.booking_date DESC";
$result = $conn->query($sql);

// Mark rejected bookings as viewed (so they disappear next time)
$conn->query("UPDATE bookings SET user_viewed = 1 WHERE user_id = $user_id AND status = 'rejected'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BookingF - My Schedule</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .p5-container {
            max-width: 1000px;
            margin: 50px auto;
            position: relative;
            z-index: 10;
        }
        .header-title {
            background: black;
            color: white;
            display: inline-block;
            padding: 10px 30px;
            font-family: 'Fjalla One';
            font-size: 2rem;
            transform: skew(-10deg);
            border: 2px solid var(--p5-red);
            margin-bottom: 20px;
            box-shadow: 5px 5px 0 var(--p5-yellow);
        }
        .my-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(0,0,0,0.8);
            color: white;
            transform: skew(-1deg);
            border: 2px solid white;
        }
        .my-table th {
            background: var(--p5-red);
            color: white;
            padding: 15px;
            text-align: left;
            font-family: 'Oswald';
            font-size: 1.2rem;
            text-transform: uppercase;
        }
        .my-table td {
            padding: 15px;
            border-bottom: 1px solid #444;
            font-family: sans-serif;
        }
        .my-table tr:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        /* Badges */
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 0.9rem;
            text-transform: uppercase;
            font-family: 'Oswald';
            display: inline-block;
        }
        .status-pending { background: orange; color: black; }
        .status-approved { background: #00b894; color: white; }
        .status-rejected { background: var(--p5-red); color: white; }
    </style>
</head>
<body>
    <canvas id="bgCanvas"></canvas>
    <div class="halftone-overlay"></div>
    
    <!-- Navbar similar to dashboard but simplified -->
    <div style="background: black; padding: 20px; border-bottom: 4px solid var(--p5-red); display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 100;">
        <h1 style="color: white; font-family: 'Fjalla One'; margin: 0; font-style: italic;">BOOKING <span style="color: var(--p5-yellow);">F</span> // MY SCHEDULE</h1>
        <a href="dashboard.php" class="btn-back-dashboard">⬅ DASHBOARD</a>
    </div>

    <div class="p5-container">
        
        <?php if ($result->num_rows > 0): ?>
            <table class="my-table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Room</th>
                        <th>Purpose</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong style="font-size: 1.1rem;"><?php echo date('d M Y', strtotime($row['booking_date'])); ?></strong><br>
                            <span style="color: #ccc;"><?php echo substr($row['start_time'],0,5); ?> - <?php echo substr($row['end_time'],0,5); ?></span>
                        </td>
                        <td>
                            <span style="color: var(--p5-yellow); font-weight: bold; font-family: 'Oswald'; font-size: 1.2rem;">
                                <?php echo htmlspecialchars($row['room_name']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                        <td>
                            <?php 
                                $status = $row['status'] ?? 'pending'; 
                                $badgeClass = 'status-' . $status;
                            ?>
                            <span class="status-badge <?php echo $badgeClass; ?>">
                                <?php echo $status; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align: center; color: white; margin-top: 50px;">
                <h2 style="font-family: 'Oswald';">NO BOOKINGS FOUND</h2>
                <p>You haven't made any reservations yet.</p>
                <a href="dashboard.php" class="p5-button" style="display: inline-block; margin-top: 20px;">BOOK A ROOM</a>
            </div>
        <?php endif; ?>

    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
