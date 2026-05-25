<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/styles.css">
    <title>Foodie - Register</title>
</head>
<body>
    <header class="l-header" id="header">
        <nav class="nav bd-container">
            <a href="index.php" class="nav__logo">Foodie</a>
            <div class="nav__menu" id="nav-menu">
                <ul class="nav__list">
                    <li class="nav__item"><a href="index.php" class="nav__link">Home</a></li>
                    <li class="nav__item"><a href="services.php" class="nav__link">Services</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav__item"><a href="logout.php" class="nav__link" style="color: #dc3545; font-weight: bold;">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                    <?php else: ?>
                        <li class="nav__item"><a href="login.php" class="nav__link">Login</a></li>
                        <li class="nav__item"><a href="register.php" class="nav__link active-link">Register</a></li>
                    <?php endif; ?>
                    <li><i class='bx bx-moon change-theme' id="theme-button"></i></li>
                </ul>
            </div>
            <div class="nav__toggle" id="nav-toggle"><i class='bx bx-menu bx-burst' style='color:#00030a'></i></div>
        </nav>
    </header>

    <main class="l-main">
        <section class="contact section bd-container" style="padding-top: 8rem; display: flex; justify-content: center;">
            <div class="contact__data" style="background-color: var(--container-color); padding: 2rem; border-radius: .5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 450px; width: 100%;">
                <span class="section-subtitle">Join us</span>
                <h2 class="section-title" style="text-align: left; margin-bottom: var(--mb-2);">Register Now!</h2>
                
                <form id="register-form" style="display: flex; flex-direction: column; gap: 1rem;">
                    <input type="text" name="username" placeholder="Username" required style="padding: 0.75rem; border-radius: .5rem; border: 1px solid var(--text-color-light); background-color: var(--body-color); color: var(--title-color);">
                    <input type="email" name="email" placeholder="Email address" required style="padding: 0.75rem; border-radius: .5rem; border: 1px solid var(--text-color-light); background-color: var(--body-color); color: var(--title-color);">
                    <input type="password" name="password" placeholder="Password" required style="padding: 0.75rem; border-radius: .5rem; border: 1px solid var(--text-color-light); background-color: var(--body-color); color: var(--title-color);">
                    <button type="submit" class="button" style="border: none; cursor: pointer; width: 100%;">Register</button>
                </form>
                <div id="register-message" style="margin-top: 1rem; font-weight: bold;"></div>
            </div>
        </section>
    </main>

    <script src="js/main.js"></script>
</body>
</html>