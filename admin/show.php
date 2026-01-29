<?php include 'header.php'; ?>

<?php 
// جلب البيانات من القاعدة
$sql = 'SELECT * FROM rooms ORDER BY id DESC';
$sql_prepare = $conn->prepare($sql);
$sql_prepare->execute();
?>


<div class="container-fluid px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-secondary fw-bold">Room Management</h2>
    </div>
    
    <hr class="text-dark" />

    <div class="row">
        <div class="col-12">
            <div class="table-scroll-container shadow-sm">
                <table class="table table-hover align-middle border custom-table mb-0">
                    <thead class="sticky-header">
                        <tr>
                            <th class="py-3 px-3">Room Name</th>
                            <th>Price</th>
                            <th class="desc-column">Description</th>
                            <th>Image</th>
                            <th class="text-center">Edit</th>
                            <th class="text-center">Delete</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        <?php 
                        while($row = $sql_prepare->fetch(PDO::FETCH_ASSOC)){
                            // المسار: نخرج من admin ونذهب لـ images الرئيسي
                            $image_path = "../images/" . $row['image_path'];
                            
                            echo '<tr>
                                <td class="fw-semibold text-dark px-3">'.$row['room_name'].'</td>
                                <td><span class="text-muted fw-bold">'.$row['price'].' $</span></td>
                                <td class="text-muted small desc-column">'.$row['description'].'</td>
                                <td>
                                   <img src="'.$image_path.'" width="70" height="70" class="rounded border shadow-sm" style="object-fit: cover;" onerror="this.src=\'../images/default.jpg\'">
                                </td> 
                                <td class="text-center">
                                    <a href="edit.php?id='.$row['id'].'" class="btn btn-secondary btn-sm px-3 text-white"> Edit </a>
                                </td> 
                                <td class="text-center">
                                    <a href="delete.php?id='.$row['id'].'" class="btn btn-outline-dark btn-sm px-3" onclick="return confirm(\'Are you sure?\')"> Delete </a>
                                </td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* صندوق السحب الجانبي */
    .table-scroll-container {
        max-height: 500px; /* طول الجدول قبل ظهور السحب */
        overflow-y: auto;
        border: 1px solid #dee2e6;
        border-radius: 8px;
    }

    /* تنسيق شكل شريط السحب (رمادي وأسود) */
    .table-scroll-container::-webkit-scrollbar {
        width: 8px;
    }
    .table-scroll-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .table-scroll-container::-webkit-scrollbar-thumb {
        background: #212529; /* لون المسحب أسود */
        border-radius: 10px;
    }

    /* تثبيت الهيدر عشان ما يختفي وقت السحب */
    .sticky-header th {
        position: sticky;
        top: 0;
        background-color: #212529 !important;
        color: #ced4da;
        z-index: 10;
        border: none;
    }

    .custom-table td {
        white-space: normal !important;
        vertical-align: middle;
    }
</style>
</main> <script src="../js/bootstrap.bundle.min.js"></script>
<script src="sidebars.js"></script>
</body>
</html>