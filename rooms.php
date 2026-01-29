<?php 
require 'config.php'; 

// جلب كل الغرف من قاعدة البيانات لعرضها بشكل ديناميكي
try {
    $sql = "SELECT * FROM `rooms`";
    $sql_prepare = $conn->prepare($sql);
    $sql_prepare->execute();
    $all_rooms = $sql_prepare->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saba Hotel - Our Rooms</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="room" id="room">

        <h1 class="heading">our <span>rooms</span></h1>

        <div class="swiper room-slider">
            <div class="swiper-wrapper">

                <?php 
                // نتحقق إذا كان هناك غرف في قاعدة البيانات
                if(count($all_rooms) > 0){ 
                    foreach($all_rooms as $room){ 
                ?>
                    <div class="swiper-slide slide">
                        <div class="image">
                            <span class="price">$<?php echo $room['price']; ?>/night</span>
                            <img src="images/<?php echo $room['image_path']; ?>" alt="">
                            <a href="#" class="fas fa-shopping-cart"></a>
                        </div>
                        <div class="content">
                            <h3><?php echo $room['room_name']; ?></h3>
                            <p><?php echo $room['description']; ?></p>
                            
                            <div class="start">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <a href="booking.php" class="btn">book now</a>
                        </div>
                    </div>
                <?php 
                    } 
                } else {
                    // رسالة تظهر في حال كان الجدول فارغاً
                    echo '<div style="width:100%; text-align:center; padding:2rem; font-size:2rem; color:#666;">
                            No rooms added yet. Please add rooms from Admin Panel.
                          </div>';
                } 
                ?>

            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>