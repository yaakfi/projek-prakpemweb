<?php
session_start();
require 'config/db.php';

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Fetch Pending Bookings
$sql_pending = "SELECT b.*, r.name as room_name, u.username 
                FROM bookings b 
                JOIN rooms r ON b.room_id = r.id 
                JOIN users u ON b.user_id = u.id 
                WHERE b.status = 'pending' 
                ORDER BY b.booking_date ASC";
$res_pending = $conn->query($sql_pending);

// Fetch All Bookings (for history/deletion)
$sql_all = "SELECT b.*, r.name as room_name, u.username 
            FROM bookings b 
            JOIN rooms r ON b.room_id = r.id 
            JOIN users u ON b.user_id = u.id 
            ORDER BY b.booking_date DESC LIMIT 50";
$res_all = $conn->query($sql_all);

// Fetch All Rooms
$sql_rooms = "SELECT * FROM rooms ORDER BY name";
$res_rooms = $conn->query($sql_rooms);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BookingF - Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .admin-section {
            background: rgba(0,0,0,0.85);
            border: 2px solid var(--p5-red);
            padding: 30px;
            margin: 30px auto;
            max-width: 1200px;
            position: relative;
            transform: skew(-1deg);
        }
        .admin-title {
            font-family: 'Fjalla One', sans-serif;
            font-size: 2rem;
            color: var(--p5-yellow);
            text-transform: uppercase;
            border-bottom: 2px solid var(--p5-white);
            margin-bottom: 20px;
            display: inline-block;
            padding-right: 20px;
        }
        
        /* Form Styles */
        .admin-form-group { margin-bottom: 15px; }
        .admin-form-group label { display: block; color: #ccc; margin-bottom: 5px; font-family: 'Oswald'; }
        .admin-input {
            width: 100%;
            background: #111;
            border: 1px solid #555;
            padding: 10px;
            color: white;
            font-family: sans-serif;
        }
        .checkbox-group { display: flex; gap: 15px; flex-wrap: wrap; }
        .checkbox-label { color: white; display: flex; align-items: center; gap: 5px; cursor: pointer; }

        /* Table Styles */
        .admin-table { width: 100%; border-collapse: collapse; color: white; margin-top: 20px; }
        .admin-table th { background: var(--p5-red); padding: 10px; text-align: left; }
        .admin-table td { border-bottom: 1px solid #444; padding: 10px; }
        .admin-table tr:hover { background: #222; }
        
        .badge-pending { background: orange; color: black; padding: 2px 6px; border-radius: 4px; font-weight: bold; }
        .badge-approved { background: #00b894; color: white; padding: 2px 6px; border-radius: 4px; font-weight: bold; } /* GREEN BADGE */
        
        .btn-action { padding: 5px 10px; text-decoration: none; font-weight: bold; font-family: 'Oswald'; display: inline-block; }
        .btn-approve { background: #00b894; color: white; } /* GREEN BUTTON */
        .btn-delete { background: var(--p5-red); color: white; }
        .btn-edit { background: var(--p5-yellow); color: black; }

        /* SCROLL FIX */
        body { overflow-y: auto !important; }
    </style>
</head>
<body>
    <canvas id="bgCanvas"></canvas>
    <div class="halftone-overlay"></div>
    
    <!-- Navbar -->
    <div style="background: black; padding: 20px; border-bottom: 4px solid var(--p5-red); display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 100;">
        <h1 style="color: white; font-family: 'Fjalla One'; margin: 0; font-style: italic;">BOOKING <span style="color: var(--p5-red);">F</span> // ADMIN</h1>
        <a href="index.php?logout" class="btn-logout-p5">LOGOUT <span style="font-size: 1.2rem;">➜</span></a>
    </div>

    <div style="padding: 20px; position: relative; z-index: 10;">
        
        <!-- ADD ROOM SECTION -->
        <div class="admin-section">
            <h2 class="admin-title">Add New Room</h2>
            <form action="includes/admin_actions.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="add_room" value="1">
                <div style="display: flex; gap: 20px;">
                    <div class="admin-form-group" style="flex: 2;">
                        <label>Room Name</label>
                        <input type="text" name="name" class="admin-input" required placeholder="e.g. F 404">
                    </div>
                    <div class="admin-form-group" style="flex: 1;">
                        <label>Capacity</label>
                        <input type="number" name="capacity" class="admin-input" required value="30">
                    </div>
                    <div class="admin-form-group" style="flex: 1;">
                        <label>Floor</label>
                        <input type="number" name="floor" class="admin-input" required value="1">
                    </div>
                </div>
                
                <!-- IMAGE UPLOAD -->
                <div class="admin-form-group">
                    <label>Room Image</label>
                    <div class="p5-file-upload-wrapper">
                        <span class="p5-file-label">CHOOSE FILE</span>
                        <input type="file" name="room_image" class="hidden-file-input" accept="image/*" onchange="document.getElementById('fileName').innerText = this.files[0] ? this.files[0].name : 'No file chosen'">
                    </div>
                    <span id="fileName" class="file-name-display">No file chosen</span>
                </div>
                
                <div class="admin-form-group">
                    <label>Facilities</label>
                    <div class="checkbox-group">
                        <label class="checkbox-label"><input type="checkbox" name="has_projector"> Projector</label>
                        <label class="checkbox-label"><input type="checkbox" name="has_hdmi"> HDMI</label>
                        <label class="checkbox-label"><input type="checkbox" name="has_ac"> AC</label>
                        <label class="checkbox-label"><input type="checkbox" name="has_sound"> Sound Sys</label>
                        <label class="checkbox-label"><input type="checkbox" name="has_whiteboard"> Whiteboard</label>
                    </div>
                </div>

                <div class="admin-form-group">
                    <input type="text" name="custom_facilities" class="admin-input" placeholder="e.g. Sofa, Gaming PC (Separated by comma)">
                </div>
                
                <button type="submit" class="btn-add-room">
                    ADD ROOM <span style="color: var(--p5-red);">✚</span>
                </button>
            </form>

             <!-- EXISTING ROOMS LIST -->
             <h3 style="color: white; font-family: 'Oswald'; margin-top: 30px; border-bottom: 2px solid #333; padding-bottom: 5px;">EXISTING ROOMS</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Room Name</th>
                        <th>Capacity</th>
                        <th>Floor</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($room = $res_rooms->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($room['name']); ?></td>
                        <td><?php echo $room['capacity']; ?></td>
                        <td><?php echo $room['floor']; ?></td>
                        <td>
                            <a href="edit_room.php?id=<?php echo $room['id']; ?>" class="btn-action btn-edit">EDIT</a>
                            <a href="includes/admin_actions.php?delete_room=<?php echo $room['id']; ?>" class="btn-action btn-delete" onclick="return confirm('WARNING: Deleting this room will delete ALL its bookings. Continue?');">DELETE</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- BOOKING MANAGEMENT -->
        <div class="admin-section">
            <h2 class="admin-title">Manage Bookings</h2>
            
            <!-- Pending List -->
            <?php if ($res_pending->num_rows > 0): ?>
            <h3 style="color: orange; font-family: 'Oswald'; border-left: 4px solid orange; padding-left: 10px; margin-bottom: 10px;">PENDING APPROVAL (<?php echo $res_pending->num_rows; ?>)</h3>
            <table class="admin-table" style="margin-bottom: 30px;">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Room</th>
                        <th>User</th>
                        <th>Purpose</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $res_pending->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['booking_date']; ?> <br> <span style="color: #888;"><?php echo substr($row['start_time'],0,5); ?> - <?php echo substr($row['end_time'],0,5); ?></span></td>
                        <td><?php echo htmlspecialchars($row['room_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                        <td>
                            <a href="includes/admin_actions.php?approve_booking=<?php echo $row['id']; ?>" class="btn-action btn-approve">APPROVE</a>
                            <a href="includes/admin_actions.php?reject_booking=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Reject this booking? User will be notified.');">REJECT</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php endif; ?>

            <!-- All Bookings List -->
            <h3 style="color: white; font-family: 'Oswald'; border-left: 4px solid white; padding-left: 10px; margin-bottom: 10px;">ALL BOOKINGS LOG</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th> <!-- CHANGED FROM ID -->
                        <th>Status</th>
                        <th>Date & Time</th> <!-- ADDED TIME -->
                        <th>Room</th>
                        <th>User</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while($row = $res_all->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $i++; ?></td> <!-- LOOP COUNTER -->
                        <td>
                            <?php if($row['status'] == 'pending'): ?>
                                <span class="badge-pending">PENDING</span>
                            <?php elseif($row['status'] == 'approved'): ?>
                            <?php elseif($row['status'] == 'approved'): ?>
                                <span class="badge-approved">APPROVED</span>
                            <?php elseif($row['status'] == 'rejected'): ?>
                                <span style="background: var(--p5-red); color: white; padding: 2px 6px; border-radius: 4px; font-weight: bold;">REJECTED</span>
                            <?php else: ?>
                                <span style="background: grey; padding: 2px 6px; border-radius: 4px;">?</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $row['booking_date']; ?> <br> <span style="color: #888;"><?php echo substr($row['start_time'],0,5); ?> - <?php echo substr($row['end_time'],0,5); ?></span></td>
                        <td><?php echo htmlspecialchars($row['room_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td>
                            <a href="edit_booking.php?id=<?php echo $row['id']; ?>" class="btn-action btn-edit">EDIT</a>
                            <a href="includes/admin_actions.php?delete_booking=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this booking permanently?');">DELETE</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
    
    <script src="assets/js/script.js?v=<?php echo time(); ?>"></script>
</body>
</html>
