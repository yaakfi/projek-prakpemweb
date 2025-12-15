<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P5X Room Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>&ver=2.4">
</head>
<body>
    <?php 
    require 'includes/auth.php'; 
    if (!isset($_SESSION['username'])) {
        header("Location: index.php");
        exit();
    }
    require 'includes/booking_actions.php';
    ?>

    <canvas id="bgCanvas"></canvas>
    
    <div class="halftone-overlay"></div>
    <div class="vignette-overlay"></div>
    <div class="scanlines"></div>
    <div class="noise-overlay"></div>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="header-left">
                <h1>BOOKING <span style="color: var(--p5-yellow);">F</span></h1>
                <div class="user-badge">
                    USER: <?php echo htmlspecialchars($_SESSION['username']); ?>
                </div>
            </div>
            <div style="display: flex; gap: 15px;">
                <a href="my_schedule.php" class="btn-my-schedule">MY SCHEDULE 📅</a>
                <a href="schedule.php" class="btn-logout-small" style="background: var(--p5-yellow); color: black; border-color: black;">ALL SCHEDULES</a>
                <a href="index.php?logout" class="btn-logout-small">LOGOUT</a>
            </div>
        </div>

        <!-- ROOM GRID -->
        <div class="room-grid">
            <?php 
            $rooms = getRooms($conn);
            if ($rooms->num_rows > 0):
                while($room = $rooms->fetch_assoc()):
            ?>
                <div class="room-card">
                    <?php
                    $bgStyle = "";
                    $hasBgClass = "";
                    
                    // Check for Uploaded Image first
                    if (!empty($room['image'])) {
                         $bgStyle = "background-image: url('" . htmlspecialchars($room['image']) . "'); background-size: cover; background-position: center;";
                         $hasBgClass = "has-bg";
                    }
                    // Fallback Logic
                    else if (strpos($room['name'], 'F 201') !== false || strpos($room['name'], 'F.201') !== false) {
                        $bgStyle = "background-image: url('assets/img/room_f201.png'); background-size: cover; background-position: center;";
                        $hasBgClass = "has-bg";
                    } else if (stripos($room['name'], 'Lab') !== false) {
                        $bgStyle = "background-image: url('assets/img/room_lab.png'); background-size: cover; background-position: center;";
                        $hasBgClass = "has-bg";
                    }
                    ?>
                    <div class="room-image <?php echo $hasBgClass; ?>" style="<?php echo $bgStyle; ?>">
                        <!-- Placeholder Image jika tidak ada gambar asli -->
                        <div class="room-capacity"><?php echo $room['capacity']; ?> PAX</div>
                        <div class="room-name-overlay">
                            <h3><?php echo htmlspecialchars($room['name']); ?></h3>
                        </div>
                    </div>
                    
                    <div class="room-details-hover">
                        <h3><?php echo htmlspecialchars($room['name']); ?></h3>
                        <p class="room-floor">FLOOR <?php echo $room['floor']; ?></p>
                        
                        <?php 
                        $facilities = [];
                        if($room['has_projector']) $facilities[] = 'Projector 📽️';
                        if($room['has_hdmi']) $facilities[] = 'HDMI 🔌';
                        if($room['has_ac']) $facilities[] = 'AC ❄️';
                        if($room['has_sound']) $facilities[] = 'Sound System 🔊';
                        if($room['has_whiteboard']) $facilities[] = 'Whiteboard 📝';
                        
                        // Custom Facilities
                        if(!empty($room['custom_facilities'])) {
                            $ex_custom = explode(',', $room['custom_facilities']);
                            foreach($ex_custom as $cf) {
                                $facilities[] = trim($cf) . ' ✨';
                            }
                        }
                        
                        $facilitiesJson = json_encode($facilities);
                        ?>

                        <div class="button-group">
                            <button class="btn-facilities" onclick='openFacilitiesModal("<?php echo htmlspecialchars($room['name']); ?>", <?php echo $facilitiesJson; ?>, this)'>FACILITIES</button>
                            <a href="booking.php?room_id=<?php echo $room['id']; ?>" class="btn-book" style="text-decoration:none;">BOOK NOW</a>
                        </div>
                    </div>
                </div>
            <?php 
                endwhile;
            endif;
            ?>
        </div>

        <!-- SCHEDULE SECTION (PERSONA STYLE) -->
    <!-- SCHEDULE SECTION REMOVED -->

    <!-- BOOKING MODAL REMOVED -->

    <!-- FACILITIES MODAL -->
    <div id="facilitiesModal" class="modal hidden">
        <div class="modal-content">
            <span class="close-modal" onclick="closeFacilitiesModal()">&times;</span>
            <h2>FACILITIES <span id="facModalRoomName" style="color: var(--p5-yellow);"></span></h2>
            <div class="modal-body">
                <ul id="facilitiesList" class="facilities-list">
                    <!-- List items will be injected here -->
                </ul>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js?v=<?php echo time(); ?>"></script>
</body>
</html>
