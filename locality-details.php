<?php
include 'db.php';

// Locality ID fetch karna
if(isset($_GET['id'])) {
    $loc_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Locality table se data nikalna
    $loc_res = mysqli_query($conn, "SELECT * FROM localities_projects WHERE id = '$loc_id'");
    $data = mysqli_fetch_assoc($loc_res);

    if(!$data) { 
        echo "<div class='container mt-5'><h2>Locality Details Not Found!</h2></div>"; 
        exit; 
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['location_name']; ?> | Destination Details</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { background-color: #f0f2f5; font-family: 'Plus Jakarta Sans', sans-serif; }
        .main-container { margin-top: 60px; margin-bottom: 60px; }

        .property-card-ultra {
            background: #ffffff;
            border-radius: 35px;
            border: 1px solid rgba(255,255,255,0.8);
            box-shadow: 0 25px 50px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        /* Slider Section */
        .slider-container { position: relative; padding: 20px; }
        .slider-container img {
            height: 520px;
            width: 100%;
            object-fit: cover;
            border-radius: 25px;
        }

        /* Content Section */
        .content-box { padding: 45px; }
        .loc-tag {
            background: #eef2ff;
            color: #4f46e5;
            padding: 7px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .prop-title { font-size: 2.5rem; font-weight: 800; color: #0f172a; margin-top: 20px; }
        
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin: 30px 0;
            background: #f8fafc;
            padding: 25px;
            border-radius: 20px;
            border: 1px solid #edf2f7;
        }

        .stat-val { display: block; font-size: 20px; font-weight: 700; color: #1e293b; }
        .stat-label { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1.2px; font-weight: 600; }

        /* Buttons */
        .action-group { display: flex; gap: 15px; margin-top: 35px; }
        .btn-sleek-dark {
            background: #0f172a;
            color: white;
            border-radius: 12px;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            transition: 0.4s;
            border: none;
            display: flex;
            align-items: center;
        }
        .btn-sleek-wa {
            background: #22c55e;
            color: white;
            border-radius: 12px;
            padding: 14px 20px;
            transition: 0.4s;
            border: none;
        }
        .btn-sleek-dark:hover, .btn-sleek-wa:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            color: white;
        }

        /* Amenities */
        .amenity-pill {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            background: white;
            border: 1px solid #f1f5f9;
            border-radius: 15px;
            margin-bottom: 12px;
            transition: 0.3s;
        }
        .amenity-pill:hover { border-color: #46bbe5; background: #f0f9ff; }
        .amenity-pill i { color: #46bbe5; font-size: 1.3rem; }
        .amenity-pill span { font-size: 15px; font-weight: 600; color: #334155; }

        /* Brochure Card */
        .brochure-box {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: white;
            padding: 40px;
            border-radius: 25px;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .btn-download-sm {
            background: #46bbe5;
            color: white;
            padding: 12px 25px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            transition: 0.3s;
        }
        .btn-download-sm:hover { background: white; color: #46bbe5; }
             .parallax-expertise {
    position: relative;
    height: 470px; /* Aap height adjust kar sakte hain */
    overflow: hidden;
    display: flex;
    align-items: center;
    border-radius:0px 0px 90px 90px;
    background-color: #000;
}

/* Background Image with Parallax Logic */
.parallax-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 120%; /* Height thodi zyada taki scroll space mile */
    background-image: url('img/services_banner.jpg'); /* Apni Pune city ki image yahan dalein */
    background-attachment: fixed; /* Main Parallax Magic */
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
    border-radius:0px 0px 90px 90px;
    z-index: 1;
}

/* Dark Overlay for Text Visibility */
.parallax-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius:0px 0px 90px 0px;
    background: linear-gradient(45deg, rgba(0,0,0,0.8) 0%, rgba(0,135,203,0.3) 100%);
    z-index: 2;
}

.parallax-content {
    position: relative;
    z-index: 3;
}

/* Creative Badge */
.badge-expertise {
    background: var(--brand-orange);
    color: white;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
}


/* Mobile Compatibility */
@media (max-width: 768px) {
    .parallax-expertise {
        height: 350px;
    }
    .parallax-bg {
        background-attachment: scroll; /* Mobile me fixed background hamesha kaam nahi karta */
    }
}
    </style>
</head>
<body>

<?php include 'header.php'; ?>
<section class="parallax-expertise">
    <div class="parallax-bg"></div> <div class="parallax-overlay"></div>
    
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-8 text-center parallax-content">
                <span class="badge-expertise">Locality</span>
                <h2 class="display-5 fw-bold text-white mt-3">Find Your Next Move</h2>
                <p class="lead text-white-50">
                 From consultation to keys—we’re with you at every step.
                </p>
              
            </div>
        </div>
    </div>
</section>
<div class="container main-container" style="margin-top:50px">
    <div class="property-card-ultra">
        <div class="row g-0">
            <div class="col-lg-6">
                <div class="slider-container">
                    <div id="localityCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php 
                            $active = true;
                            // Checking img1, img2, img3, img4 from database
                            for($i=1; $i<=4; $i++): 
                                $img_key = "img".$i;
                                if(!empty($data[$img_key])): 
                            ?>
                                <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
                                    <img src="uploads/<?php echo $data[$img_key]; ?>" alt="Destination View">
                                </div>
                            <?php $active = false; endif; endfor; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#localityCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#localityCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="content-box">
                    <span class="loc-tag"><i class="bi bi-stars me-1"></i> Featured Destination</span>
                    <h1 class="prop-title"><?php echo $data['location_name']; ?></h1>
                    
                    <div class="stats-grid">
                        <div>
                            <span class="stat-label">Total Inventory</span>
                            <span class="stat-val"><?php echo $data['property_count']; ?> Projects</span>
                        </div>
                        <div>
                            <span class="stat-label">Investment Starts</span>
                            <span class="stat-val text-primary"><?php echo $data['price_range']; ?></span>
                        </div>
                    </div>

                    <p class="text-muted" style="line-height: 1.8;">
                        <?php echo $data['location_description']; ?>
                    </p>

                    <div class="action-group">
                        <a href="contact.php" class="btn-sleek-dark text-decoration-none">
                            <i class="bi bi-telephone-outbound me-2"></i> Contact Expert
                        </a>

                        <a href="https://wa.me/919175751267?text=I'm interested in knowing more about <?php echo $data['location_name']; ?>" 
                           target="_blank" 
                           class="btn-sleek-wa text-decoration-none">
                            <i class="bi bi-whatsapp fs-5"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-0 p-5" style="background: #fafafb; border-top: 1px solid #f1f5f9;">
            <div class="col-lg-8 pe-lg-5">
                <h5 class="fw-bold mb-4" style="color: #0f172a;">Locality Highlights & Amenities</h5>
                <div class="row">
                    <?php 
                    if(!empty($data['amenities'])){
                        $items = explode(",", $data['amenities']); 
                        foreach($items as $item) {
                            echo "
                            <div class='col-md-6'>
                                <div class='amenity-pill shadow-sm'>
                                    <i class='bi bi-patch-check-fill'></i>
                                    <span>" . trim($item) . "</span>
                                </div>
                            </div>";
                        }
                    } else {
                        echo "<p class='text-muted'>Amenities data coming soon...</p>";
                    }
                    ?>
                </div>
            </div>
            
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="brochure-box shadow-lg">
                    <i class="bi bi-file-earmark-bar-graph display-4 mb-3 text-info"></i>
                    <h5 class="fw-bold">Area Report 2026</h5>
                    <p class="small opacity-75">Download the complete investment analysis and locality map for <?php echo $data['location_name']; ?>.</p>
                    
                    <?php if(!empty($data['brochure'])): ?>
                        <a href="uploads/<?php echo $data['brochure']; ?>" class="btn-download-sm" download>
                            <i class="bi bi-download me-2"></i> DOWNLOAD BROCHURE
                        </a>
                    <?php else: ?>
                        <button class="btn-download-sm opacity-50" disabled>COMING SOON</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>