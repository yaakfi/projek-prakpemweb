<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM rooms WHERE id=$id");
if ($result->num_rows == 0) {
    die("Room not found");
}
$room = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BookingF - Edit Room</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .admin-section {
            background: rgba(0,0,0,0.85);
            border: 2px solid var(--p5-yellow);
            padding: 30px;
            margin: 50px auto;
            max-width: 800px;
            transform: skew(-1deg);
        }
        .admin-form-group { margin-bottom: 15px; }
        .admin-form-group label { display: block; color: var(--p5-yellow); margin-bottom: 5px; font-family: 'Oswald'; }
        .checkbox-label { color: white; display: flex; align-items: center; gap: 5px; cursor: pointer; }
        .admin-input { width: 100%; background: #222; border: 1px solid #555; padding: 10px; color: white; }
        /* SCROLL FIX */
        body { overflow-y: auto !important; }
    </style>
</head>
<body>
    <canvas id="bgCanvas"></canvas>
    <div class="halftone-overlay"></div>
    
    <div class="dashboard-container">
        <div class="admin-section">
            <h2 style="color: var(--p5-white);">BOOKING <span style="color: var(--p5-red);">F</span> // EDIT: <span style="color: var(--p5-red);"><?php echo htmlspecialchars($room['name']); ?></span></h2>
            
            <form action="includes/admin_actions.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="update_room" value="1">
                <input type="hidden" name="id" value="<?php echo $room['id']; ?>">
                
                <div class="admin-form-group">
                    <label>Room Name</label>
                    <input type="text" name="name" class="admin-input" value="<?php echo htmlspecialchars($room['name']); ?>" required>
                </div>
                
                <div style="display: flex; gap: 20px;">
                    <div class="admin-form-group" style="flex: 1;">
                        <label>Capacity</label>
                        <input type="number" name="capacity" class="admin-input" value="<?php echo $room['capacity']; ?>" required>
                    </div>
                    <div class="admin-form-group" style="flex: 1;">
                        <label>Floor</label>
                        <input type="number" name="floor" class="admin-input" value="<?php echo $room['floor']; ?>" required>
                    </div>
                </div>

                <div class="admin-form-group">
                    <label>New Image (Leave empty to keep current)</label>
                    <div class="p5-file-upload-wrapper">
                        <span class="p5-file-label">CHOOSE NEW FILE</span>
                        <input type="file" name="room_image" class="hidden-file-input" onchange="document.getElementById('editFileName').innerText = this.files[0] ? this.files[0].name : 'No file chosen'">
                    </div>
                    <span id="editFileName" class="file-name-display">No file chosen</span>
                    <?php if($room['image']): ?>
                        <p style="color: #888; font-size: 0.8rem; margin-top: 5px;">Current: <?php echo basename($room['image']); ?></p>
                    <?php endif; ?>
                </div>

                <div class="admin-form-group">
                    <label>Facilities</label>
                    <div class="checkbox-group" style="display: flex; gap: 15px; flex-wrap: wrap;">
                        <label class="checkbox-label"><input type="checkbox" name="has_projector" <?php if($room['has_projector']) echo 'checked'; ?>> Projector</label>
                        <label class="checkbox-label"><input type="checkbox" name="has_hdmi" <?php if($room['has_hdmi']) echo 'checked'; ?>> HDMI</label>
                        <label class="checkbox-label"><input type="checkbox" name="has_ac" <?php if($room['has_ac']) echo 'checked'; ?>> AC</label>
                        <label class="checkbox-label"><input type="checkbox" name="has_sound" <?php if($room['has_sound']) echo 'checked'; ?>> Sound Sys</label>
                        <label class="checkbox-label"><input type="checkbox" name="has_whiteboard" <?php if($room['has_whiteboard']) echo 'checked'; ?>> Whiteboard</label>
                    </div>
                </div>

                <div class="admin-form-group">
                    <label>Custom Facilities</label>
                    <input type="text" name="custom_facilities" class="admin-input" value="<?php echo htmlspecialchars($room['custom_facilities']); ?>">
                </div>

                <div style="margin-top: 20px; display: flex; justify-content: space-between;">
                    <a href="admin_dashboard.php" class="btn-cancel">CANCEL</a>
                    <button type="submit" class="p5-button" style="padding: 12px 40px; font-size: 1.1rem; letter-spacing: 1px;">
                        UPDATE ROOM <span style="color: var(--p5-red); margin-left: 5px;">⟳</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>
