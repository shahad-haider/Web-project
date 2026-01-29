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
     <!-- about start -->
     <section class="about" id="about">
        <h1 class="heading">about <span>us</span></h1>
        <div class="row">
            <div class="image">
                <img src="images/about.jpg" alt="">
            </div>
            <div class="content">
                <h3>Welcome To Taj Saba Hotel</h3>
                <p>Amidst the medieval town, spread with palaces, mosques and quaint little bazaars, 
                    you will find a haven of luxury and comfort Our hotel enjoys an ideal location at the crossroads of business in Sana'a. 
                    The Taj Seba Hotel is centrally located in Sana'a
                    , the capital of Yemen, and encompasses cultural and commercial districts.</p>

                <div class="philosophy">
                    <div class="philosophy-item">
                        <i class="fas fa-globe"></i>
                        <h4>Global Elegance</h4>
                        <p> Taj Saba Hotel combines luxury and classic design to give you an unforgettable experience.</p>
                    </div>
                    <div class="philosophy-item">
                        <i class="fas fa-heart"></i>
                        <h4>Exceptional Hospitality</h4>
                        <p> We have a dedicated team whose top priority is delivering exceptional service to our guests</p>
                    </div>
                    <div class="philosophy-item">
                        <i class="fas fa-leaf"></i>
                        <h4>Sustainable Luxury</h4>
                        <p> Sustainable luxury means offering exceptional comfort while caring for the environment and future generations.</p>
                    </div> 
                </div>
            </div>
        </div>
     </section>

    <!-- about end -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>