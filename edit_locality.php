<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $res = mysqli_query($conn, "SELECT * FROM localities_projects WHERE id = '$id'");
    $data = mysqli_fetch_assoc($res);
}

if(isset($_POST['update_locality'])){
    $loc_name = mysqli_real_escape_string($conn, $_POST['location_name']);
    $loc_desc = mysqli_real_escape_string($conn, $_POST['location_description']);
    $prop_count = mysqli_real_escape_string($conn, $_POST['property_count']);
    $price_range = mysqli_real_escape_string($conn, $_POST['price_range']);
    $amenities = mysqli_real_escape_string($conn, $_POST['amenities']);

    $img_sql = "";
    for($i = 1; $i <= 4; $i++) {
        $field_name = "img" . $i;
        if(!empty($_FILES[$field_name]["name"])) {
            $file_name = "loc_" . time() . "_" . $_FILES[$field_name]["name"];
            move_uploaded_file($_FILES[$field_name]["tmp_name"], "uploads/" . $file_name);
            $img_sql .= ", img$i = '$file_name'";
        }
    }

    $sql = "UPDATE localities_projects SET 
            location_name = '$loc_name', 
            location_description = '$loc_desc', 
            property_count = '$prop_count', 
            price_range = '$price_range', 
            amenities = '$amenities' 
            $img_sql 
            WHERE id = '$id'";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Updated Successfully!'); window.location='add_locality.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Locality - Daunify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; padding: 50px 0; }
        .edit-card { background: white; border-radius: 25px; padding: 40px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .preview-img { width: 100px; height: 60px; object-fit: cover; border-radius: 8px; margin-top: 5px; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="edit-card">
                <h3 class="fw-bold mb-4">Edit Locality: <?php echo $data['location_name']; ?></h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Locality Name</label>
                            <input type="text" name="location_name" class="form-control" value="<?php echo $data['location_name']; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Project Count</label>
                            <input type="number" name="property_count" class="form-control" value="<?php echo $data['property_count']; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Price Range</label>
                            <input type="text" name="price_range" class="form-control" value="<?php echo $data['price_range']; ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="location_description" class="form-control" rows="4"><?php echo $data['location_description']; ?></textarea>
                        </div>
                        <div class="col-12">
                            <div class="p-3 bg-light rounded border">
                                <label class="fw-bold mb-2">Update Visuals</label>
                                <div class="row">
                                    <?php for($i=1; $i<=4; $i++): ?>
                                    <div class="col-md-3">
                                        <input type="file" name="img<?php echo $i; ?>" class="form-control form-control-sm mb-1">
                                        <img src="uploads/<?php echo $data['img'.$i]; ?>" class="preview-img">
                                    </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mt-4 text-center">
                            <button type="submit" name="update_locality" class="btn btn-primary px-5 py-2 fw-bold">Update Locality</button>
                            <a href="add_locality.php" class="btn btn-light px-5 py-2 fw-bold ms-2">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>