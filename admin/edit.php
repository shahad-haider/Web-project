<?php
include "header.php"; 

$msg = ""; 

// 1. جلب بيانات الغرفة (تأكدي أن الـ ID يأتي من الرابط أو من الفورم)
$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : null);

if ($id) {
    $stmt = $conn->prepare("SELECT * FROM rooms WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $room = $stmt->fetch(PDO::FETCH_ASSOC);
}

// 2. معالجة تحديث البيانات عند ضغط الزر
if (isset($_POST['update'])) {
    $room_name   = trim($_POST['room_name']);
    $price       = trim($_POST['price']);
    $description = trim($_POST['description']);
    $id_to_update = $_POST['id']; // الـ ID المخفي في الفورم

    // معالجة الصورة
    if (!empty($_FILES['image_path']['name'])) {
        $image_name = $_FILES['image_path']['name'];
        move_uploaded_file($_FILES['image_path']['tmp_name'], "../images/" . $image_name);
    } else {
        $image_name = $_POST['old_image']; 
    }

    // أمر التحديث (تأكدي أن أسماء الأعمدة تطابق قاعدة بياناتك بالضبط)
    $sql = "UPDATE rooms SET room_name = :room_name, price = :price, 
            description = :description, image_path = :image_path WHERE id = :id";
    
    $stmt = $conn->prepare($sql);
    $check = $stmt->execute([
        ':room_name'   => $room_name,
        ':price'       => $price,
        ':description' => $description,
        ':image_path'  => $image_name,
        ':id'          => $id_to_update
    ]);

    if ($check) {
        // إذا نجح التعديل، نجلب البيانات الجديدة فوراً لعرضها في الصفحة
        $stmt = $conn->prepare("SELECT * FROM rooms WHERE id = :id");
        $stmt->execute([':id' => $id_to_update]);
        $room = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $msg = "<div class='alert alert-success fw-bold'> The edit was successful! The changes are now visible . </div>";
    } else {
        $msg = "<div class='alert alert-danger'> An error occurred; data was not saved.</div>";
    }
}
?>

<main class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <?= $msg; ?>

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Room Details</h5>
                    <a href="show.php" class="btn btn-sm btn-light">Back to List</a>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $room['id'] ?>">
                        <input type="hidden" name="old_image" value="<?= $room['image_path'] ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Room Name</label>
                            <input type="text" name="room_name" class="form-control" value="<?= $room['room_name'] ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Price ($)</label>
                                <input type="number" name="price" class="form-control" value="<?= $room['price'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Room Image</label>
                                <input type="file" name="image_path" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="4"><?= $room['description'] ?></textarea>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end align-items-center">
                            <a href="show.php" class="btn-cancel">Cancel</a>
    
                             <button type="submit" name="update" class="btn-execute"> EXECUTE</button>
                        </div>
            
                        <div class="text-center mb-3">
                           <p class="text-muted small">Current Image:</p>
                           <img src="../images/<?= $room['image_path'] ?>" width="150" class="img-thumbnail">
                        </div>

                        <hr>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="show.php" class="btn btn-outline-secondary me-md-2">Cancel / Back</a>
                            <button type="submit" name="update" class="btn btn-primary px-5">Save Changes (Update)</button>
                        </div>
                        <div class="card mt-4">
    <div class="card-body">
        <div class="table-responsive"> <table class="table table-striped">
                </table>
        </div>
    </div>
</div>

<style>
    /* تنسيق خاص للأزرار عشان ما تخرب */
    .btn-execute {
        background-color: #212529; /* أسود هادي */
        color: white;
        padding: 8px 24px;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.5px; /* مسافة بسيطة جداً بين الحروف */
        white-space: nowrap; /* يمنع الأحرف من النزول فوق بعض */
        transition: 0.3s;
    }
    .btn-execute:hover {
        background-color: #343a40;
        color: #fff;
    }
    .btn-cancel {
        background-color: #e9ecef; /* رمادي فاتح جداً */
        color: #495057;
        padding: 8px 20px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        font-size: 14px;
        text-decoration: none;
        margin-right: 10px;
        transition: 0.3s;
    }
    .btn-cancel:hover {
        background-color: #dee2e6;
        color: #212529;
    }
</style>


                    </form>
                </div>
            </div>
        </div>
    </div>
</main>