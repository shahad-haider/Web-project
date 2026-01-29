<?php
require 'config.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['book_btn'])) {
        
        // استقبال البيانات
        $name      = $_POST['name'];
        $phone     = $_POST['phone'];
        $email     = $_POST['email'];
        $room_type = $_POST['room_type'];
        $check_in  = $_POST['check_in'];
        $check_out = $_POST['check_out'];
        $adults    = $_POST['adults'];
        $children  = $_POST['children'];
        $rooms     = $_POST['rooms'];

        // التحقق: هل أي حقل أساسي فارغ؟
        if(empty($name) || empty($phone) || empty($email) || empty($check_in) || empty($check_out) || empty($room_type)) {
            echo "<script>alert('Please fill in all required fields!');</script>";
        } else {
            // إذا كانت البيانات كاملة.. نقوم بالإدخال
            $sql = "INSERT INTO bookings (guest_name, guest_phone, guest_email, room_type, check_in, check_out, adults, children, rooms) 
                    VALUES (:namee, :phone, :email, :typee, :inn, :outt, :adults, :child, :rooms)";
            
            $sql_prepare = $conn->prepare($sql);
            
            $data = [
                ':namee'  => $name,
                ':phone'  => $phone,
                ':email'  => $email,
                ':typee'  => $room_type,
                ':inn'    => $check_in,
                ':outt'   => $check_out,
                ':adults' => $adults,
                ':child'  => $children,
                ':rooms'  => $rooms
            ];

            if ($sql_prepare->execute($data)) {
                $show_success = true; 
            }
        }
    }
}
?>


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

     <!-- booking form start -->
    <section class="book" id="reservation">
      <h1 class="heading">Book <span>Now</span></h1>
      <div class="container">
        <section class="availability">
            <form action="" method="POST" >
                <div class="box">
                    <p>check in <span>*</span></p>
                    <input type="date" name="check_in" class="input" required>
                </div>
                <div class="box">
                       <p>check out <span>*</span></p>
                       <input type="date" name="check_out" class="input" required> 
                </div>
                <div class="box">
                    <p>adults <span>*</span></p>
                    <select name="adults" id="" class="input" required>
                        <option value="">Select adults</option>
                        <option value="1">1 adults</option>
                        <option value="2">2 adults</option>
                        <option value="3">3 adults</option>
                        <option value="4">4 adults</option>
                        <option value="5">5 adults</option>
                        <option value="6">6 adults</option> 
                    </select>
                </div>
                <div class="box">
                    <p>children <span>*</span></p>
                    <select name="children" id="" class="input" required>
                        <option value="">Select children</option>
                        <option value="0">0 children</option>
                        <option value="1">1 child</option>
                        <option value="2">2 childs</option>
                        <option value="3">3 childs</option>
                        <option value="4">4 childs</option>
                        <option value="5">5 childs</option>
                        <option value="6">6 childs</option> 
                    </select>
                </div>
                <div class="box">
                    <p>rooms<span>*</span></p> 
                    <select name="rooms" id="" class="input" required>
                        <option value="">Select rooms</option>
                        <option value="1">1 room</option>
                        <option value="2">2 rooms</option>
                        <option value="3">3 rooms</option>
                        <option value="4">4 rooms</option>
                        <option value="5">5 rooms</option>
                        <option value="6">6 rooms</option> 
                    </select>
                </div>
                <div class="box">
                    <p>Room Type <span>*</span></p>
                    <select name="room_type" class="input" required>
                      <option value="" disabled selected>Select Room Type</option>
                      <option value="business">Business Suite</option>
                      <option value="standard">Standard Room</option>
                      <option value="exclusive">Exclusive Room</option>
                      <option value="standard-double">Standard Double Room</option>
                      <option value="deluxe-double">Deluxe Double Room</option>
                     </select>
                </div>
                <div class="box">
                    <p>your name <span>*</span></p>
                    <input type="text" name="name" placeholder="Enter your full name" class="input" required>
                </div>
                <div class="box">
                    <p>your phone <span>*</span></p>
                    <input type="number" name="phone" placeholder="Enter your phone number" class="input" required>
                </div>
                <div class="box">
                     <p>Your Email <span>*</span></p>
                     <input type="email" name="email"   placeholder="example@mail.com" class="input" required>
                </div>
                <div class="box">
                      <button type="submit" name="book_btn" class="btn">Check Availability</button>
                </div>

            </form>
        </section>
      </div>
    </section>

     <!-- booking form end -->

      <div id="availability-dialog" class="dialog-overlay" style="display:none;">
        <div class="dialog-box">
            <div class="loader" id="loader"></div>
            <div id="dialog-content" style="display:none;">
                <i class="fas fa-check-circle" style="color: #ff1696; font-size: 4rem;"></i>
                <h3 style="font-size: 2rem; margin: 1.5rem 0;">Room is Available!</h3>
                <p style="font-size: 1.4rem; color: #666;">Your request has been sent to Taj Saba Hotel.</p>
                <button type="button" onclick="closeDialog()" class="btn" style="margin-top: 1rem;">OK</button>
            </div>
        </div>
    </div>
   <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
   <script src="script.js"></script>  

   <script>
function checkAvailability() {
    // نجلب العناصر
    const dialog = document.getElementById('availability-dialog');
    const loader = document.getElementById('loader');
    const content = document.getElementById('dialog-content');

    if (dialog && loader && content) {
        // نغير الـ display من none إلى flex
        dialog.style.display = 'flex';
        loader.style.display = 'block';
        content.style.display = 'none';

        // بعد ثانيتين تظهر الرسالة
        setTimeout(() => {
            loader.style.display = 'none';
            content.style.display = 'block';
        }, 2000);
    } else {
        alert("Success! Room is Available.");
    }
}

function closeDialog() {
    document.getElementById('availability-dialog').style.display = 'none';
}
</script>
<?php if(isset($show_success) && $show_success): ?>
<script>
    window.onload = function() {
        checkAvailability(); // هذه الدالة التي تظهر البوكس
    };
</script>
<?php endif; ?>
</body>
</html>    