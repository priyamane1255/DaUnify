<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

// --- INSERT LOGIC ---
if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $loc = mysqli_real_escape_string($conn, $_POST['location_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $prop_count = mysqli_real_escape_string($conn, $_POST['property_count']);
    $amenities = mysqli_real_escape_string($conn, $_POST['amenities']);

    $target_dir = "uploads/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $img_names = [];
    for($i = 1; $i <= 4; $i++) {
        $field_name = "img" . $i;
        if(!empty($_FILES[$field_name]["name"])) {
            $file_name = time() . "_" . $_FILES[$field_name]["name"];
            move_uploaded_file($_FILES[$field_name]["tmp_name"], $target_dir . $file_name);
            $img_names[$i] = $file_name;
        } else { $img_names[$i] = ""; }
    }

    $brochure = "";
    if(!empty($_FILES["brochure"]["name"])) {
        $brochure = time() . "_" . $_FILES["brochure"]["name"];
        move_uploaded_file($_FILES["brochure"]["tmp_name"], $target_dir . $brochure);
    }

    $sql = "INSERT INTO featured_properties (title, location_name, property_count, price, img1, img2, img3, img4, brochure, amenities) 
            VALUES ('$title', '$loc', '$prop_count', '$price', '{$img_names[1]}', '{$img_names[2]}', '{$img_names[3]}', '{$img_names[4]}', '$brochure', '$amenities')";
    
    if(mysqli_query($conn, $sql)){ 
        echo "<script>alert('Property Added Successfully!'); window.location='add_property.php';</script>"; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Properties - Daunify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f7f6; font-family: 'Plus Jakarta Sans', sans-serif; }
        .admin-card { background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; padding: 30px; margin-bottom: 40px; }
        .btn-save { background: #0f172a; color: white; border-radius: 10px; padding: 12px; font-weight: 600; width: 100%; border: none; }
        .table-container { background: white; border-radius: 20px; padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .prop-img-sm { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .badge-price { background: #eef2ff; color: #4f46e5; font-weight: 700; padding: 5px 10px; border-radius: 6px; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-building-up text-primary me-2"></i> Manage Properties</h2>
        <a href="dashboard.php" class="btn btn-outline-dark rounded-pill px-4">Back to Dashboard</a>
    </div>

    <div class="admin-card">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Property Title</label>
                    <input type="text" name="title" class="form-control rounded-3" placeholder="e.g. Amanora Park" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Location Name</label>
                    <input type="text" name="location_name" class="form-control rounded-3" placeholder="e.g. Hadapsar, Pune" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Configuration</label>
                    <input type="text" name="property_count" class="form-control rounded-3" placeholder="e.g. 2 & 3 BHK">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Starting Price</label>
                    <input type="text" name="price" class="form-control rounded-3" placeholder="e.g. 85 Lacs*">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Brochure (PDF)</label>
                    <input type="file" name="brochure" class="form-control rounded-3">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Amenities (Comma separated)</label>
                    <textarea name="amenities" class="form-control rounded-3" rows="2" placeholder="Gym, Pool, Club House..."></textarea>
                </div>
                
                <div class="col-12 mb-4">
                    <div class="p-3 bg-light rounded-4 border border-dashed">
                        <label class="fw-bold mb-2">Upload Images (Max 4)</label>
                        <div class="row">
                            <div class="col-md-3"><input type="file" name="img1" class="form-control form-control-sm mb-2" required> <small>Main Image</small></div>
                            <div class="col-md-3"><input type="file" name="img2" class="form-control form-control-sm mb-2"> <small>Gallery 2</small></div>
                            <div class="col-md-3"><input type="file" name="img3" class="form-control form-control-sm mb-2"> <small>Gallery 3</small></div>
                            <div class="col-md-3"><input type="file" name="img4" class="form-control form-control-sm mb-2"> <small>Gallery 4</small></div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mx-auto">
                    <button type="submit" name="submit" class="btn-save shadow">Save Property Listing</button>
                </div>
            </div>
        </form>
    </div>

    <div class="table-container">
        <h4 class="fw-bold mb-4">Listed Properties</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Project Name</th>
                        <th>Location</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $fetch = mysqli_query($conn, "SELECT * FROM featured_properties ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($fetch)){
                    ?>
                    <tr>
                        <td><img src="uploads/<?php echo $row['img1']; ?>" class="prop-img-sm"></td>
                        <td><span class="fw-bold"><?php echo $row['title']; ?></span><br><small class="text-muted"><?php echo $row['property_count']; ?></small></td>
                        <td><?php echo $row['location_name']; ?></td>
                        <td><span class="badge-price"><?php echo $row['price']; ?></span></td>
                        <td>
                            <a href="edit_property.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-pencil"></i></a>
                            <a href="delete_property.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>