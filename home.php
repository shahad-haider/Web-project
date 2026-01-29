<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Website</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- swiper js cdn link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <!-- custom css link -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <!-- home start -->

    <section class="home" id="home">
        <div class="swiper home-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide slide" style="background: url(images/home-1.PNG) no-repeat;">
                    <div class="content">
                     <h3 class="fade-item">LUXURY LIVING</h3>
                     <h2 class="fade-item">Discover Your Hotel</h2>
                        <div class="button-group">
                            <a href="rooms.php" class="btn fade-item">OUR ROOM</a>
                            <a href="booking.php" class="btn btn-outline fade-item">BOOK NOW</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide slide" style="background: url(images/home-2.PNG) no-repeat;">
                    <div class="content">
                     <h3 class="fade-item">LUXURY LIVING</h3>
                     <h2 class="fade-item">Discover Your Hotel </h2>
                        <div class="button-group">
                            <a href="rooms.php" class="btn fade-item">OUR ROOM</a>
                            <a href="booking.php" class="btn btn-outline fade-item">BOOK NOW</a>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide slide" style="background: url(images/home-3.PNG) no-repeat;">
                    <div class="content">
                     <h3 class="fade-item">LUXURY LIVING</h3>
                     <h2 class="fade-item">Discover Your Hotel </h2>
                        <div class="button-group">
                            <a href="#room" class="btn fade-item">OUR ROOM</a>
                            <a href="#reservation" class="btn btn-outline fade-item">BOOK NOW</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

     <!-- home end -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>