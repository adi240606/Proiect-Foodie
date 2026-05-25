<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/styles.css">
    <title>Status - Foodie</title>
</head>
<body>

    <header class="l-header" id="header">
        <nav class="nav bd-container">
            <a href="index.php" class="nav__logo">Foodie</a>
            <div class="nav__menu" id="nav-menu">
                <ul class="nav__list">
                    <li class="nav__item"><a href="index.php" class="nav__link">Home</a></li>
                    <li class="nav__item"><a href="services.php" class="nav__link">Services</a></li>
                    <li><i class='bx bx-moon change-theme' id="theme-button"></i></li>
                </ul>
            </div>
            <div class="nav__toggle" id="nav-toggle">
                <i class='bx bx-menu bx-burst' style='color:#00030a'></i>
            </div>
        </nav>
    </header>

    <main class="l-main">
        <section class="contact section bd-container" style="padding-top: 8rem; display: flex; justify-content: center;">
            <div class="contact__data" style="background-color: var(--container-color); padding: 2rem; border-radius: .5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 500px; width: 100%; text-align: center;">
                <span class="section-subtitle">System Status</span>
                <h2 class="section-title" style="text-align: center; margin-bottom: var(--mb-2);">Notification</h2>
                
                <div style="background-color: var(--body-color); padding: 1.5rem; border-radius: .5rem; margin-bottom: var(--mb-2); color: var(--title-color); border: 1px solid var(--text-color-light); word-wrap: break-word;">
                    <?php 
                        if (isset($_GET['msg'])) {
                            echo htmlspecialchars($_GET['msg']);
                        } 
                        else if (isset($_GET['sim_link']) && ($_GET['sim_link'] == '1' || $_GET['sim_link'] == 'true')) {
                            $email = htmlspecialchars($_GET['email']);
                            $code = htmlspecialchars($_GET['code']);
                            echo "Cont creat în baza de date! (XAMPP Simulator): <br><br>";
                            echo "<a href='verify.php?email=$email&code=$code' class='button' style='margin-top: 1rem; display: inline-block;'>Apasă aici pentru a simula confirmarea pe email</a>";
                        } 
                        else {
                            echo "Nicio acțiune detectată.";
                        }
                    ?>
                </div>

                <a href="index.php" class="button">Înapoi la Prima Pagină</a>
            </div>
        </section>
    </main>

    <footer class="footer bd-container">
        <div class="footer__container bd-grid">
            <div class="footer__content">
                <a href="#" class="footer__logo">Foodie Restaurant</a>
                <span class="footer__description">Restaurant</span>
            </div>
            <div class="footer__content">
                <h3 class="footer__title">Services</h3>
                <ul>
                    <li><a href="services.php" class="footer__link">Delivery</a></li>
                    <li><a href="services.php" class="footer__link">Fast food</a></li>
                </ul>
            </div>
        </div>
        <p class="footer__copy">&#169; Sturza Adrian. All rights reserved</p>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>