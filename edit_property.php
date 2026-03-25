<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

// 1. Pehle data fetch karein jo edit karna hai
if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $res = mysqli_query($conn, "SELECT * FROM featured_properties WHERE id = '$id'");
    $data = mysqli_fetch_assoc($res);
    if(!$data) { echo "Property not found!"; exit; }
}

// 2. Update Logic
if(isset($_POST['update'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $loc = mysqli_real_escape_string($conn, $_POST['location_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $prop_count = mysqli_real_escape_string($conn, $_POST['property_count']);
    $amenities = mysqli_real_escape_string($conn, $_POST['amenities']);

    $target_dir = "uploads/";
    $img_sql = "";

    // Loop for 4 images
    for($i = 1; $i <= 4; $i++) {
        $field_name = "img" . $i;
        if(!empty($_FILES[$field_name]["name"])) {
            $file_name = time() . "_" . $_FILES[$field_name]["name"];
            if(move_uploaded_file($_FILES[$field_name]["tmp_name"], $target_dir . $file_name)) {
                // Purani image delete karna (Optional but good)
                if(!empty($data['img'.$i])) { unlink($target_dir . $data['img'.$i]); }
                $img_sql .= ", img$i = '$file_name'";
            }
        }
    }

    // Brochure update logic
    $brochure_sql = "";
    if(!empty($_FILES["brochure"]["name"])) {
        $bro_name = time() . "_" . $_FILES["brochure"]["name"];
        move_uploaded_file($_FILES["brochure"]["tmp_name"], $target_dir . $bro_name);
        if(!empty($data['brochure'])) { unlink($target_dir . $data['brochure']); }
        $brochure_sql = ", brochure = '$bro_name'";
    }

    $sql = "UPDATE featured_properties SET 
            title = '$title', 
            location_name = '$loc', 
            property_count = '$prop_count', 
            price = '$price', 
            amenities = '$amenities' 
            $img_sql $brochure_sql 
            WHERE id = '$id'";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Property Updated Successfully!'); window.location='add_property.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Property - Daunify Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
        .edit-card { background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; margin-top: 50px; }
        .preview-img { width: 100px; height: 70px; object-fit: cover; border-radius: 10px; margin-top: 10px; border: 2px solid #e2e8f0; }
        .btn-update { background: #4f46e5; color: white; border-radius: 10px; padding: 12px; font-weight: 600; width: 100%; border: none; transition: 0.3s; }
        .btn-update:hover { background: #4338ca; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="edit-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold m-0">Edit Property Details</h2>
                    <a href="add_property.php" class="btn btn-light rounded-pill px-4">Cancel & Go Back</a>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Property Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo $data['title']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Location</label>
                            <input type="text" name="location_name" class="form-control" value="<?php echo $data['location_name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Configuration</label>
                            <input type="text" name="property_count" class="form-control" value="<?php echo $data['property_count']; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Price Range</label>
                            <input type="text" name="price" class="form-control" value="<?php echo $data['price']; ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-semibold">Amenities (Comma separated)</label>
                            <textarea name="amenities" class="form-control" rows="3"><?php echo $data['amenities']; ?></textarea>
                        </div>

                        <div class="col-12 mb-4">
                            <div class="p-4 bg-light rounded-4 border">
                                <h6 class="fw-bold mb-3">Update Images (Leave empty to keep existing)</h6>
                                <div class="row text-center">
                                    <?php for($i=1; $i<=4; $i++): ?>
                                    <div class="col-md-3 col-6 mb-3">
                                        <label class="small fw-bold">Image <?php echo $i; ?></label>
                                        <input type="file" name="img<?php echo $i; ?>" class="form-control form-control-sm">
                                        <?php if(!empty($data['img'.$i])): ?>
                                            <img src="uploads/<?php echo $data['img'.$i]; ?>" class="preview-img shadow-sm">
                                        <?php endif; ?>
                                    </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Update Brochure (PDF)</label>
                            <input type="file" name="brochure" class="form-control">
                            <?php if(!empty($data['brochure'])): ?>
                                <small class="text-success"><i class="bi bi-file-check"></i> Current: <?php echo $data['brochure']; ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4 offset-md-4">
                            <button type="submit" name="update" class="btn-update shadow">Update Property</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>