<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P5X Booking</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>&ver=3.1">
    <style>
        /* Specific styles for booking page */
        .booking-container {
            display: flex;
            justify-content: center; /* Center the form */
            margin-top: 20px;
        }
        .booking-left {
            flex: 0 0 600px; /* Fixed width for nice centered form */
            max-width: 100%;
            background: var(--p5-black);
            border: 2px solid var(--p5-white);
            padding: 20px;
            transform: skew(-2deg);
            box-shadow: 10px 10px 0 var(--p5-red);
        }
        .booking-header {
            margin-bottom: 20px;
            border-bottom: 2px solid var(--p5-red);
            padding-bottom: 10px;
        }
        .booking-header h2 {
            margin: 0;
            color: var(--p5-white);
            text-transform: uppercase;
            font-style: italic;
        }
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--p5-white);
            text-decoration: none;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .back-btn:hover {
            color: var(--p5-yellow);
            text-decoration: underline;
        }

        /* SCROLL FIX */
        body { overflow-y: auto !important; }
    </style>
</head>
<body>
    <?php 
    require 'includes/auth.php'; 
    require 'includes/booking_actions.php';

    if (!isset($_SESSION['username'])) {
        header("Location: index.php");
        exit();
    }

    $room_id = isset($_GET['room_id']) ? intval($_GET['room_id']) : 0;
    $date_param = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
    $room = null;

    // Fetch room details (Inline for now, or add to booking_actions.php)
    if ($room_id) {
        $sql = "SELECT * FROM rooms WHERE id = $room_id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $room = $result->fetch_assoc();
        }
    }

    if (!$room) {
        echo "<h1 style='color:white; text-align:center; margin-top:50px;'>ROOM NOT FOUND</h1>";
        echo "<center><a href='dashboard.php' style='color:yellow;'>Back to Dashboard</a></center>";
        exit();
    }
    ?>

    <canvas id="bgCanvas"></canvas>
    <div class="halftone-overlay"></div>
    <div class="vignette-overlay"></div>
    <div class="scanlines"></div>
    <div class="noise-overlay"></div>

    <a href="dashboard.php" class="btn-phantom">
        <div class="content-wrapper">
            <!-- Ikon SVG Panah -->
            <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5"></path>
                <path d="M12 19l-7-7 7-7"></path>
            </svg>
            
            <!-- Teks -->
            <span>BACK TO DASHBOARD</span>
        </div>
    </a>

    <div class="dashboard-container">

        <div class="dashboard-header">
            <div class="header-left">
                <h1>BOOKING <span style="color: var(--p5-yellow);"><?php echo htmlspecialchars($room['name']); ?></span></h1>
            </div>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="message" style="background: rgba(255, 165, 0, 0.2); border-color: orange; color: orange;">
                BOOKING SUBMITTED: WAITING FOR APPROVAL!
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="message">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <div class="booking-container">
            <!-- LEFT: FORM -->
            <div class="booking-left">
                <div class="booking-header">
                    <h2>BOOKING <span style="color: var(--p5-yellow);">F</span> // RESERVATION</h2>
                </div>
                
                <form method="POST" action="includes/booking_actions.php" class="booking-form">
                    <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                    <input type="hidden" name="book_room" value="1">
                    <input type="hidden" name="redirect_to" value="booking"> 
                    
                    <div class="form-group">
                        <label style="color: var(--p5-white); font-weight: bold; display: block; margin-bottom: 5px;">DATE</label>
                        <input type="date" name="booking_date" id="bookingDate" value="<?php echo htmlspecialchars($date_param); ?>" required onchange="loadSchedule(<?php echo $room_id; ?>)" style="width: 100%; padding: 10px; background: #333; border: 1px solid #555; color: white;">
                    </div>
                    
                    <div style="display: flex; gap: 10px; margin-top: 15px;">
                        <div class="form-group" style="flex: 1;">
                            <label style="color: var(--p5-white); font-weight: bold; display: block; margin-bottom: 5px;">START</label>
                            <input type="time" name="start_time" required style="width: 100%; padding: 10px; background: #333; border: 1px solid #555; color: white;">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label style="color: var(--p5-white); font-weight: bold; display: block; margin-bottom: 5px;">END</label>
                            <input type="time" name="end_time" required style="width: 100%; padding: 10px; background: #333; border: 1px solid #555; color: white;">
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 15px;">
                        <label style="color: var(--p5-white); font-weight: bold; display: block; margin-bottom: 5px;">PURPOSE</label>
                        <input type="text" name="purpose" placeholder="e.g. Kuliah Tambahan" required style="width: 100%; padding: 10px; background: #333; border: 1px solid #555; color: white;">
                    </div>

                    <button type="submit" class="btn-submit" style="margin-top: 20px; background: var(--p5-yellow); color: black;">CONFIRM BOOKING</button>
                </form>
            </div>

            <!-- RIGHT: SCHEDULE REMOVED PER REQ -->
        </div>
    </div>

    <script src="assets/js/script.js?v=<?php echo time(); ?>"></script>
    <script>
        // Auto load schedule if date is set
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('bookingDate').value) {
                loadSchedule(<?php echo $room_id; ?>);
            }
        });
    </script>
</body>
</html>
