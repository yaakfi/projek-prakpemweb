<?php 
require 'includes/auth.php'; 
require 'config/db.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Fetch ALL upcoming bookings
$sql = "SELECT b.*, r.name as room_name, u.username 
        FROM bookings b 
        JOIN rooms r ON b.room_id = r.id 
        JOIN users u ON b.user_id = u.id 
        WHERE b.booking_date >= CURDATE()
        ORDER BY b.booking_date ASC, b.start_time ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P5X Global Schedule</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
<style>
    /* Specific styles for Schedule Page */
    .schedule-page-container {
        width: 95vw;
        max-width: 1200px;
        margin: 50px auto;
        position: relative;
        z-index: 10;
        padding-bottom: 50px;
    }

    .schedule-header-large {
        background: #000;
        border: 4px solid var(--p5-red);
        padding: 20px 40px;
        transform: skew(-2deg);
        margin-bottom: 30px;
        box-shadow: 10px 10px 0 var(--p5-yellow);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .schedule-header-large h1 {
        margin: 0;
        color: var(--p5-white);
        font-size: 3rem;
        font-family: 'Merriweather', serif;
        font-style: italic;
        text-shadow: 3px 3px 0 var(--p5-dark-red);
    }

    .schedule-table-container {
        transform: skew(-1deg);
        background: rgba(0,0,0,0.9);
        border: 2px solid var(--p5-white);
        box-shadow: 0 0 20px rgba(0,0,0,0.5);
    }

    .p5-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 4px; /* Row spacing */
        color: white;
        font-family: 'Oswald', sans-serif;
    }

    .p5-table thead tr {
        background: var(--p5-red);
    }

    .p5-table th {
        padding: 15px;
        text-align: left;
        font-size: 1.2rem;
        text-transform: uppercase;
        color: var(--p5-white);
        border-bottom: 4px solid var(--p5-black);
    }

    .p5-table tbody tr {
        background: #222;
        transition: all 0.2s;
    }

    .p5-table tbody tr:hover {
        background: var(--p5-yellow);
        color: black;
        transform: scale(1.01);
        box-shadow: 0 5px 10px rgba(0,0,0,0.5);
    }

    .p5-table td {
        padding: 15px;
        border-top: 1px solid #444;
        border-bottom: 1px solid #444;
        font-size: 1rem;
    }

    /* Column Specifics */
    .col-date { font-weight: bold; letter-spacing: 1px; }
    .col-time { color: var(--p5-yellow); font-family: monospace; font-size: 1.1rem; }
    .col-room { font-weight: 900; text-transform: uppercase; }
    .col-user { font-style: italic; }
    
    /* Hover overrides */
    .p5-table tbody tr:hover .col-time { color: var(--p5-red); font-weight: bold; }
    
    .status-badge {
        background: var(--p5-black);
        color: var(--p5-white);
        padding: 4px 10px;
        font-size: 0.8rem;
        border: 1px solid var(--p5-white);
    }

    /* Search Bar Styles */
    .search-container {
        margin-bottom: 20px;
        display: flex;
        justify-content: flex-end;
    }

    .search-input {
        background: #000;
        border: 2px solid var(--p5-white);
        color: var(--p5-white);
        padding: 10px 20px;
        font-family: 'Oswald', sans-serif;
        font-size: 1.1rem;
        width: 300px;
        transform: skew(-10deg);
        transition: all 0.3s;
        outline: none;
    }

    .search-input:focus {
        border-color: var(--p5-yellow);
        box-shadow: 5px 5px 0 var(--p5-red);
        transform: skew(-10deg) translate(-2px, -2px);
    }

    .search-input::placeholder {
        color: #666;
        text-transform: uppercase;
    }
</style>
</head>
<body>
    <canvas id="bgCanvas"></canvas>
    <div class="halftone-overlay"></div>
    <div class="vignette-overlay"></div>

    <div class="schedule-page-container">
        <!-- HEADER -->
        <div class="schedule-header-large">
            <div>
                <h1>BOOKING <span style="color: var(--p5-red);">F</span> // SCHEDULE</h1>
                <div style="height: 3px; background: var(--p5-white); width: 100%; margin-top: 5px;"></div>
                <p style="margin: 5px 0 0 0; font-family: 'Oswald'; color: #ccc;">MONITORING SYSTEM // <?php echo date('Y'); ?></p>
            </div>
            
            <a href="dashboard.php" class="btn-phantom" style="margin: 0; z-index: 999;">
                <div class="content-wrapper">
                    <svg class="arrow-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
                    <span>DASHBOARD</span>
                </div>
            </a>
        </div>

        <!-- SEARCH & FILTER BAR -->
        <div class="search-container" style="gap: 10px;">
            <input type="date" id="scheduleDate" class="search-input" style="width: 200px; color-scheme: dark;" onchange="filterSchedule()">
            <input type="text" id="scheduleSearch" class="search-input" placeholder="SEARCH ROOM OR USER..." onkeyup="filterSchedule()">
        </div>

        <!-- TABLE -->
        <div class="schedule-table-container">
            <table class="p5-table">
                <thead>
                    <tr>
                        <th width="15%">DATE</th>
                        <th width="15%">TIME</th>
                        <th width="15%">ROOM</th>
                        <th width="20%">BOOKED BY</th>
                        <th width="35%">PURPOSE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): 
                            $rawDate = $row['booking_date'];
                            $dateObj = new DateTime($row['booking_date']);
                            $dateStr = $dateObj->format('M d, Y');
                            $start = date('H:i', strtotime($row['start_time']));
                            $end = date('H:i', strtotime($row['end_time']));
                        ?>
                        <tr data-date="<?php echo $rawDate; ?>">
                            <td class="col-date"><?php echo $dateStr; ?></td>
                            <td class="col-time"><?php echo $start; ?> - <?php echo $end; ?></td>
                            <td class="col-room"><?php echo htmlspecialchars($row['room_name']); ?></td>
                            <td class="col-user">
                                <span class="status-badge">USER</span> <?php echo htmlspecialchars($row['username']); ?>
                                <?php if(isset($row['status']) && $row['status'] == 'pending'): ?>
                                    <br><span style="background: orange; color: black; font-weight: bold; font-size: 0.7rem; padding: 2px 4px; border-radius: 2px;">PENDING</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 50px;">
                                <h2 style="color: #666;">NO UPCOMING BOOKINGS FOUND</h2>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="assets/js/script.js?v=<?php echo time(); ?>"></script>
    <script>
        function filterSchedule() {
            // Declare variables
            var searchInput, dateInput, filter, dateValue, table, tr, tdRoom, tdUser, i, txtValueRoom, txtValueUser, rowDate;
            
            searchInput = document.getElementById("scheduleSearch");
            dateInput = document.getElementById("scheduleDate");
            
            filter = searchInput.value.toUpperCase();
            dateValue = dateInput.value; // YYYY-MM-DD
            
            table = document.querySelector(".p5-table tbody");
            tr = table.getElementsByTagName("tr");

            // Loop through all table rows
            for (i = 0; i < tr.length; i++) {
                // If it's the "No bookings" row, skip validation but we might hide it if we have results? 
                // Actually the "No bookings" row usually has colspan, checking text content might be enough or check class.
                // But for now let's focus on data rows.
                
                tdRoom = tr[i].getElementsByTagName("td")[2];
                tdUser = tr[i].getElementsByTagName("td")[3];
                rowDate = tr[i].getAttribute("data-date");
                
                if (tdRoom || tdUser) {
                    txtValueRoom = tdRoom ? (tdRoom.textContent || tdRoom.innerText) : "";
                    txtValueUser = tdUser ? (tdUser.textContent || tdUser.innerText) : "";
                    
                    // Logic: Match Search AND Match Date
                    var matchSearch = (txtValueRoom.toUpperCase().indexOf(filter) > -1 || txtValueUser.toUpperCase().indexOf(filter) > -1);
                    var matchDate = true;
                    
                    if (dateValue) {
                        if (rowDate !== dateValue) {
                            matchDate = false;
                        }
                    }
                    
                    if (matchSearch && matchDate) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>
</body>
</html>
