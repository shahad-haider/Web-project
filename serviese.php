<?php 
require 'config.php'; 

// جلب الخدمات باستخدام أسماء أعمدتك بالضبط
try {
    $sql = "SELECT * FROM `services`";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $all_services = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <?php include 'header.php'; ?>

    <section class="services" id="services">
        <h1 class="heading">our <span>services</span></h1>

        <div class="box-container">
            
            <?php 
            if(count($all_services) > 0){ 
                // هذا الجزء سيكرر نفسه بناءً على الخدمات الموجودة في قاعدة البيانات فقط
                foreach($all_services as $service){ 
            ?>
                <div class="box">
                     <i class="<?php echo $service['service_icon']; ?>"></i>
                     <h3><?php echo $service['service_title']; ?></h3>
                     <p><?php echo $service['description']; ?></p>
                </div>
            <?php 
                } 
            } else { 
                // إذا كان الجدول فارغاً، تظهر هذه الرسالة للأدمن
                echo '<p class="empty" style="width:100%; text-align:center; font-size:2rem;">No services found. Please add them from Admin Panel.</p>';
            } 
            ?>

        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>