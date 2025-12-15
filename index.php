<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookingF - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <?php 
    require 'includes/auth.php'; 
    if (isset($_SESSION['username'])) {
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    }
    ?>
    <canvas id="bgCanvas"></canvas>
    
    <div class="halftone-overlay"></div>
    <div class="vignette-overlay"></div>
    <div class="scanlines"></div>
    <div class="noise-overlay"></div>

    <?php if (!isset($_SESSION['username'])): ?>
        <div class="character-container">
            <img src="assets/img/character.png" alt="Phantom Thief" class="character-img">
        </div>
    <?php endif; ?>

    <div class="ui-container">
        <?php if (isset($_SESSION['username'])): ?>
            <!-- Should be redirected, but just in case -->
            <script>window.location.href = 'dashboard.php';</script>
        <?php else: ?>


            <div class="auth-card" id="loginCard">
                <div class="card-header">
                    <h2>BOOKING <span style="color: var(--p5-red);">F</span></h2>
                    <div class="decoration-line"></div>
                </div>
                <?php if ($message): ?>
                    <div class="message"><?php echo $message; ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="input-group">
                        <input type="text" name="username" required placeholder="USERNAME">
                        <span class="focus-border"></span>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" required placeholder="PASSWORD">
                        <span class="focus-border"></span>
                    </div>
                    <button type="submit" name="login" class="btn-submit">TAKE YOUR HEART</button>
                </form>
                <p class="switch-text">Don't have an account? <span onclick="toggleAuth()">Register</span></p>
            </div>

            <div class="auth-card hidden" id="registerCard">
                <div class="card-header">
                    <h2>BOOKING <span style="color: var(--p5-red);">F</span> // REGISTER</h2>
                    <div class="decoration-line"></div>
                </div>
                <form method="POST" action="">
                    <div class="input-group">
                        <input type="text" name="username" required placeholder="USERNAME">
                        <span class="focus-border"></span>
                    </div>
                    <div class="input-group">
                        <input type="email" name="email" required placeholder="EMAIL">
                        <span class="focus-border"></span>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" required placeholder="PASSWORD">
                        <span class="focus-border"></span>
                    </div>
                    <button type="submit" name="register" class="btn-submit">JOIN US</button>
                </form>
                <p class="switch-text">Already have an account? <span onclick="toggleAuth()">Login</span></p>
            </div>
        <?php endif; ?>
    </div>

    <script src="assets/js/script.js?v=<?php echo time(); ?>"></script>
</body>
</html>
