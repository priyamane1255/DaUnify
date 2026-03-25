<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

// --- INSERT LOGIC ---
if(isset($_POST['submit_locality'])){
    $loc_name = mysqli_real_escape_string($conn, $_POST['location_name']);
    $loc_desc = mysqli_real_escape_string($conn, $_POST['location_description']);
    $prop_count = mysqli_real_escape_string($conn, $_POST['property_count']);
    $price_range = mysqli_real_escape_string($conn, $_POST['price_range']);
    $amenities = mysqli_real_escape_string($conn, $_POST['amenities']);

    $target_dir = "uploads/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $img_names = [];
    for($i = 1; $i <= 4; $i++) {
        $field_name = "img" . $i;
        if(!empty($_FILES[$field_name]["name"])) {
            $file_name = "loc_" . time() . "_" . $_FILES[$field_name]["name"];
            move_uploaded_file($_FILES[$field_name]["tmp_name"], $target_dir . $file_name);
            $img_names[$i] = $file_name;
        } else { $img_names[$i] = ""; }
    }

    $brochure = "";
    if(!empty($_FILES["brochure"]["name"])) {
        $brochure = "guide_" . time() . "_" . $_FILES["brochure"]["name"];
        move_uploaded_file($_FILES["brochure"]["tmp_name"], $target_dir . $brochure);
    }

    $sql = "INSERT INTO localities_projects (location_name, location_description, property_count, price_range, img1, img2, img3, img4, brochure, amenities) 
            VALUES ('$loc_name', '$loc_desc', '$prop_count', '$price_range', '{$img_names[1]}', '{$img_names[2]}', '{$img_names[3]}', '{$img_names[4]}', '$brochure', '$amenities')";
    
    if(mysqli_query($conn, $sql)){ 
        echo "<script>alert('Locality Added Successfully!'); window.location='add_locality.php';</script>"; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Localities - Daunify Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
        .admin-card { background: white; border-radius: 20px; border: none; padding: 35px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 40px; }
        .form-control, .form-select { border-radius: 10px; padding: 12px; border: 1px solid #e2e8f0; }
        .btn-primary-custom { background: #4f46e5; border: none; border-radius: 10px; padding: 12px 25px; font-weight: 600; color: white; width: 100%; transition: 0.3s; }
        .btn-primary-custom:hover { background: #4338ca; transform: translateY(-2px); }
        .table-container { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .loc-img-sm { width: 70px; height: 50px; object-fit: cover; border-radius: 8px; }
        .badge-loc { background: #f0fdf4; color: #16a34a; font-weight: 700; padding: 6px 12px; border-radius: 8px; font-size: 12px; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold m-0 text-dark">Localities Management</h2>
            <p class="text-muted">Manage area-specific projects and insights</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-dark rounded-pill px-4"><i class="bi bi-arrow-left me-2"></i> Dashboard</a>
    </div>

    <div class="admin-card">
        <h4 class="fw-bold mb-4"><i class="bi bi-plus-circle text-primary me-2"></i> Add New Locality</h4>
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Locality Name</label>
                    <input type="text" name="location_name" class="form-control" placeholder="e.g. Wakad, Pune" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Property Count</label>
                    <input type="number" name="property_count" class="form-control" placeholder="e.g. 24">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Price Range</label>
                    <input type="text" name="price_range" class="form-control" placeholder="e.g. ₹6K - ₹9K/sqft">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="location_description" class="form-control" rows="3" placeholder="Connectivity, schools, hospitals..."></textarea>
                </div>
                <div class="col-md-8 mb-4">
                    <label class="form-label fw-semibold">Area Amenities (Comma separated)</label>
                    <input type="text" name="amenities" class="form-control" placeholder="Metro, IT Park, Expressway...">
                </div>
                <div class="col-md-4 mb-4">
                    <label class="form-label fw-semibold">Area Guide (PDF)</label>
                    <input type="file" name="brochure" class="form-control">
                </div>

                <div class="col-12 mb-4">
                    <div class="p-3 bg-light rounded-4 border border-dashed">
                        <label class="fw-bold mb-2">Upload Locality Visuals (Max 4)</label>
                        <div class="row">
                            <div class="col-md-3"><input type="file" name="img1" class="form-control form-control-sm mb-2" required><small>Main Image</small></div>
                            <div class="col-md-3"><input type="file" name="img2" class="form-control form-control-sm mb-2"><small>Gallery 2</small></div>
                            <div class="col-md-3"><input type="file" name="img3" class="form-control form-control-sm mb-2"><small>Gallery 3</small></div>
                            <div class="col-md-3"><input type="file" name="img4" class="form-control form-control-sm mb-2"><small>Gallery 4</small></div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mx-auto">
                    <button type="submit" name="submit_locality" class="btn-primary-custom shadow-sm">Save Locality Details</button>
                </div>
            </div>
        </form>
    </div>

    <div class="table-container">
        <h4 class="fw-bold mb-4">Active Localities</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Preview</th>
                        <th>Name</th>
                        <th>Count</th>
                        <th>Price Range</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $fetch = mysqli_query($conn, "SELECT * FROM localities_projects ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($fetch)){
                    ?>
                    <tr>
                        <td><img src="uploads/<?php echo $row['img1']; ?>" class="loc-img-sm"></td>
                        <td><span class="fw-bold"><?php echo $row['location_name']; ?></span></td>
                        <td><span class="badge-loc"><?php echo $row['property_count']; ?> Projects</span></td>
                        <td><small class="text-muted fw-bold"><?php echo $row['price_range']; ?></small></td>
                        <td class="text-center">
                            <a href="edit_locality.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-pencil"></i></a>
                            <a href="delete_locality.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this locality data?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>