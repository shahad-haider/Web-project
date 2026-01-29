<?php 
require 'config.php'; 

// 1. جلب بيانات الصور من جدول المعرض
try {
    // سنقوم بجلب الصور بحيث تظهر الأحدث أولاً
    $sql = "SELECT * FROM `gallery` ORDER BY id DESC";
    $sql_prepare = $conn->prepare($sql);
    $sql_prepare->execute();
    $all_images = $sql_prepare->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Website - Gallery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <section class="gallery" id="gallery">
        <h1 class="heading">our <span>gallery</span></h1>

        <div class="swiper gallery-slider">
            <div class="swiper-wrapper">

                <?php 
                // 2. التحقق من وجود صور في القاعدة ثم تكرار عرضها
                if(count($all_images) > 0){ 
                    foreach($all_images as $img){ 
                ?>
                    <div class="swiper-slide slide">
                        <img src="images/<?php echo $img['image_path']; ?>" alt="Gallery Image">
                        <div class="icon">
                            <i class="fas fa-magnifying-glass-plus"></i>
                        </div>
                    </div>
                <?php 
                    } 
                } else {
                    // رسالة تظهر إذا كان الجدول فارغاً
                    echo '<div style="width:100%; text-align:center; padding:2rem; font-size:1.5rem; color:#666;">
                            No images in the gallery yet.
                          </div>';
                } 
                ?>

            </div> 
            <div class="swiper-pagination"></div> 
        </div> 
    </section>

    <div class="popup-image">
        <div class="popup-header">
            <span class="image-count">1 / <?php echo count($all_images); ?></span>
            <span class="close-btn">&times;</span>
        </div>
        <button class="prev-btn">&#10094;</button>
        <button class="next-btn">&#10095;</button>
        <img src="" alt="">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="script.js"></script>

</body>
</html>