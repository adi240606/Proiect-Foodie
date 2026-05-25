<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>


    <link rel="stylesheet" href="css/styles.css">

    <title>Foodie</title>
</head>
<body>

    <a href="#" class="scrolltop" id="scroll-top">
        <i class='bx bx-chevron-up scrolltop__icon'></i>
    </a>

    <header class="l-header" id="header">
        <nav class="nav bd-container">
            <a href="index.php" class="nav__logo">Foodie </a>

            <div class="nav__menu" id="nav-menu">
                
<ul class="nav__list">
    <li class="nav__item"><a href="index.php" class="nav__link">Home</a></li>
    <li class="nav__item"><a href="services.php" class="nav__link">Services</a></li>

    <?php if(isset($_SESSION['user_id'])): ?>
        <li class="nav__item"><a href="logout.php" class="nav__link" style="color: #dc3545; font-weight: bold;">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
    <?php else: ?>
        <li class="nav__item"><a href="login.php" class="nav__link">Login</a></li>
        <li class="nav__item"><a href="register.php" class="nav__link">Register</a></li>
    <?php endif; ?>

    <li><i class='bx bx-moon change-theme' id="theme-button"></i></li>
</ul>
            </div>

            <div class="nav__toggle" id="nav-toggle">
                <i class='bx bx-menu bx-burst' style='color:#00030a'  ></i>
            </div>

        </nav>
    </header>

    <main class="l-main">
        <!--========== HOME ==========-->
        <section class="home section " id="home">
            <div class="home__container bd-container bd-grid">
                <div class="home__data">
                    <h1 class="home__title"> Taste It. Love It. Enjoy Foodie. </h1>
                    <h2 class="home__subtitle">Try the best food in <br> town.</h2>
                    <a href="#" class="button">View Menu</a>
                </div>

                <img src="img/home.jpg" alt="" class="home__img">
            </div>
        </section>
         <!--========== ABOUT ==========-->
        <section class="about section section--hidden bd-container" id="about">
            <div class="about__container  bd-grid">
                <div class="about__data">
                    <span class="section-subtitle about__initial">About us</span>
                    <h2 class="section-title about__initial">We cook the best <br> tasty food</h2>
                    <p class="about__description">Our signature rice and curry dish is inspired by the rich culinary traditions of South Asia. It’s served with a variety of flavorful accompaniments such as tangy relishes, creamy spiced gravies, sautéed greens with herbs or coconut, and crispy fried elements like flatbreads or chips. This comforting and vibrant combination reflects the heart of home-style cooking and is a standout favorite on our menu..</p>
                    <a href="#" class="button">Explore history</a>
                </div>

                <img src="img/about.jpg" alt="" class="about__img">
            </div>
        </section>


 <!--===== APP =======-->
 <section class="app section section--hidden bd-container">
    <div class="app__container bd-grid">
        <div class="app__data">
            <span class="section-subtitle app__initial">App</span>
            <h2 class="section-title app__initial">App is aviable</h2>
            <p class="app__description">Find our application and download it, you can make reservations, food orders, see your deliveries on the way and much more.</p>
            <div class="app__stores">
                <a href="#"><img src="img/app1.png" alt="" class="app__store"></a>
                <a href="#"><img src="img/app2.png" alt="" class="app__store"></a>
            </div>
        </div>

        <img src="img/mobile_app.png" alt="" class="app__img">
    </div>
</section>



</main>


 <!--========== FOOTER ==========-->
 <footer class="footer bd-container">
    <div class="footer__container bd-grid">
        <div class="footer__content">
            <a href="#" class="footer__logo">Foodie Restaurant</a>
            <span class="footer__description">Restaurant</span>
            <div>
                <a href="#" class="footer__social"><i class='bx bxl-facebook'></i></a>
                <a href="#" class="footer__social"><i class='bx bxl-instagram'></i></a>
                <a href="#" class="footer__social"><i class='bx bxl-twitter'></i></a>
            </div>
        </div>

        <div class="footer__content">
            <h3 class="footer__title">Services</h3>
            <ul>
                <li><a href="#" class="footer__link">Delivery</a></li>
                <li><a href="#" class="footer__link">Pricing</a></li>
                <li><a href="#" class="footer__link">Fast food</a></li>
                <li><a href="#" class="footer__link">Reserve your spot</a></li>
            </ul>
        </div>

        <div class="footer__content">
            <h3 class="footer__title">Information</h3>
            <ul>
                <li><a href="#" class="footer__link">Event</a></li>
                <li><a href="#" class="footer__link">Contact us</a></li>
                <li><a href="#" class="footer__link">Privacy policy</a></li>
                <li><a href="#" class="footer__link">Terms of services</a></li>
            </ul>
        </div>

        <div class="footer__content">
            <h3 class="footer__title">Adress</h3>
            <ul>
                <li>test street</li>
                <li>zlatna</li>
                <li>0778654342</li>
                <li>test@email.com</li>
            </ul>
        </div>
    </div>

    <p class="footer__copy">&#169; Sturza Adrian. All rights reserved</p>
</footer>

    <script src="https://unpkg.com/scrollreveal"></script>

    <script src="js/main.js"></script>
</body>
</html>