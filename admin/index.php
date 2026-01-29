<?php
include "header.php"; // تأكدي أن header.php يحتوي على اتصال قاعدة البيانات $conn

if(isset($_POST['save'])){
    $room_name   = trim($_POST['room_name']);
    $price       = trim($_POST['price']);
    $description = trim($_POST['description']);

    // معالجة الصورة
    $image_name = $_FILES['image_path']['name'];
    $path_from  = $_FILES['image_path']['tmp_name'];
    $path_to = "../images/" . $image_name;
    
    // التأكد من وجود مجلد images
    if (!is_dir('images')) {
        mkdir('images', 0777, true);
    }

    if(move_uploaded_file($path_from, $path_to)){
        // جملة الإضافة لجدول rooms
        $sql = "INSERT INTO rooms (room_name, price, description, image_path) 
                VALUES (:room_name, :price, :description, :image_path)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':room_name'   => $room_name,
            ':price'       => $price,
            ':description' => $description,
            ':image_path'  => $image_name // نخزن اسم الصورة فقط
        ]);
        
        echo "<div class='alert alert-success'>تمت إضافة الغرفة بنجاح!</div>";
    } else {
        echo "<div class='alert alert-danger'>فشل في رفع الصورة!</div>";
    }
}
?>

<main class="d-flex flex-nowrap bg-light">
    <div class="container-fluid mt-2">
        <div class="d-flex mt-2"> <span class="fs-4">Room Form</span> </div>
        <hr/>
        <div class="row mt-0">
            <div class="col-lg-10">
                <div class="card text-muted">
                    <div class="card-header">Add New Room</div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data" id="adminForm">
                            
                            <div class="mb-3 mt-3">
                                <label for="room_name">Room Name:</label>
                                <input type="text" class="form-control" id="room_name" placeholder="ex: Deluxe Suite" name="room_name" required>
                            </div>

                            <div class="mb-3">
                                <label for="price">Price ($):</label>
                                <input type="number" class="form-control" id="price" placeholder="ex: 150" name="price" required>
                            </div>

                            <div class="mb-3">
                                <label for="description">Description:</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Room details..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="image_path">Room Image:</label>
                                <input type="file" class="form-control" id="image_path" name="image_path" required>
                            </div>
                            
                            <button type="submit" name="save" class="btn btn-primary">Save Room</button>
                            <a href="show.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="../js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById("adminForm").addEventListener("submit", function(e) {
    let fileInput = document.getElementById("image_path");
    let file = fileInput.files[0];

    if (!file) {
        alert("من فضلك اختر صورة");
        e.preventDefault();
        return;
    }

    let allowedTypes = ["image/jpeg", "image/png", "image/jpg", "image/gif"];
    if (!allowedTypes.includes(file.type)) {
        alert("الملف المرفوع يجب أن يكون صورة فقط (JPG, PNG, GIF)");
        fileInput.value = ""; 
        e.preventDefault();
    }
});
</script>