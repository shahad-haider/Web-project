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

  
    <!-- review  starts -->
<section class="review" id="review">

    <h2 class="heading"> client's <span>review</span> </h2>

    <div class="swiper review-slider">

        <div class="swiper-wrapper">

            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>
                <p>Absolutely exceptional stay! the attention to detail in service was remarkable. from the moment we arrived, the staff went above and beyond to ensure our comfort. the private beach access made our honeymoon truly unforgettable.</p>
                <div class="user">
                    <img src="images/pic-1.png" alt="">
                    <div class="user-info">
                        <h3>john doe</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>
                <p>An amazing experience from start to finish. The rooms were spacious and clean, and the view of the ocean was breathtaking. I would highly recommend this hotel to anyone looking for luxury and peace.</p>
                <div class="user">
                    <img src="images/pic-2.png" alt="">
                    <div class="user-info">
                        <h3>jane smith</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>
                <p>The best vacation I've ever had! The staff was so friendly and the food at the restaurant was world-class. Everything was perfect, and we can't wait to come back again next year!</p>
                <div class="user">
                    <img src="images/pic-3.png" alt="">
                    <div class="user-info">
                        <h3>alex johnson</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="swiper-pagination"></div>

    </div>

</section>
<!-- review ends -->

<!-- footer  starts -->
          <section class="footer">
            <div class="box-container">
                <div class="box">
                    <h3 class="brand-name">Taj Saba Hotel</h3>
                    <p class="info-text">Experience luxury and comfort at ite finest. Subscribe to our newletter for 
                        exclusive offers updates.</p>
                        <form class="newsletter-form">
                            <input type="email" placeholder="Enter your email">
                            <button type="submit">Subscribe</button>
                        </form>
                </div>
                <div class="box">
                    <h3>contact info</h3>
                    <a href="#"><i class="fas fa-phone"></i>+123-534-8765</a>
                    <a href="#"><i class="fas fa-phone"></i>+123-765-5453</a>
                    <a href="#"><i class="fas fa-envelope"></i>Hotelier@gmail.com</a>
                    <a href="#"><i class="fas fa-map"></i>Sesame, USA</a>
                    <div class="share">
                        <a href="#" class="fab fa-facebogk-f"></a>
                        <a href="#" class="fab fa-instagram"></a>
                        <a href="#" class="fab fa-twitter"></a>
                        <a href="#" class="fab fa-pinterest"></a>
                    </div>
                </div>
                <div class="box">
                    <h3>Quick links</h3>
                    <a href="home.php"><i class="fas fa-arrow-right"></i>Home</a>
                    <a href="about.php"><i class="fas fa-arrow-right"></i>About</a>
                    <a href="rooms.php"><i class="fas fa-arrow-right"></i>Rooms</a>
                    <a href="gallery.php"><i class="fas fa-arrow-right"></i>Gallery</a>
                    <a href="serviese.php"><i class="fas fa-arrow-right"></i>services</a>
                </div>
                <div class="box">
                    <h3>Extra Links</h3>
                    <a href="#"><i class="fas fa-arrow-right"></i>Refund Policy</a>
                    <a href="#"><i class="fas fa-arrow-right"></i>Terms & Conditions</a>
                    <a href="#"><i class="fas fa-arrow-right"></i>Privacy policy</a>
                    <a href="#"><i class="fas fa-arrow-right"></i>FAQs</a>
                    <a href="#"><i class="fas fa-arrow-right"></i>Careers</a>
                    <a href="#"><i class="fas fa-arrow-right"></i>Sitemap</a>
                </div>
            </div>

            
          </section>
          <!-- footer  ends -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
   
    <script>
var swiper = new Swiper(".review-slider", {
    loop: true,
    grabCursor: true,
    spaceBetween: 20,
    centeredSlides: true, // يخلي المراجعة في نص الصندوق بالضبط
    autoplay: {
        delay: 7500,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination", // تفعيل النقاط
        clickable: true, // يخليكِ تضغطي على النقطة
    },
});
</script>
</body>
</html>   