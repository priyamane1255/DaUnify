<?php
include 'db.php';
$p_id = mysqli_real_escape_string($conn, $_GET['id']); 
$res = mysqli_query($conn, "SELECT * FROM featured_properties WHERE id = '$p_id'");
$data = mysqli_fetch_assoc($res);

if(!$data) { echo "<h2>Property not found!</h2>"; exit; }
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
    body { background-color: #f0f2f5; font-family: 'Plus Jakarta Sans', sans-serif; }
    
    .main-container { margin-top: 40px; margin-bottom: 60px; }

    .property-card-ultra {
        background: #ffffff;
        border-radius: 30px;
        border: 1px solid rgba(255,255,255,0.8);
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    /* Left Side: Elegant Slider */
    .slider-container { position: relative; padding: 15px; }
    .slider-container img {
        height: 500px;
        width: 100%;
        object-fit: cover;
        border-radius: 20px;
    }

    /* Right Side: Sleek Info */
    .content-box { padding: 40px; }
    .loc-tag {
        background: #eef2ff;
        color: #4f46e5;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
    }

    .prop-title { font-size: 2.2rem; font-weight: 800; color: #1e293b; margin-top: 15px; }
    
    .stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin: 25px 0;
        background: #f8fafc;
        padding: 20px;
        border-radius: 15px;
    }

    .stat-val { display: block; font-size: 18px; font-weight: 700; color: #0f172a; }
    .stat-label { font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 1px; }

    /* Small Sleek Buttons */
    .action-group { display: flex; gap: 12px; margin-top: 30px; }
    .btn-sleek-dark {
        background: #0f172a;
        color: white;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 14px;
        font-weight: 600;
        transition: 0.3s;
        border: none;
    }
    .btn-sleek-wa {
        background: #22c55e;
        color: white;
        border-radius: 10px;
        padding: 10px 15px;
        transition: 0.3s;
        border: none;
    }
    .btn-sleek-dark:hover, .btn-sleek-wa:hover { opacity: 0.9; transform: translateY(-2px); color: white;}

    /* Amenities Grid */
    .amenity-pill {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 10px;
        transition: 0.3s;
    }
    .amenity-pill i { color: #46bbe5; font-size: 1.2rem; }
    .amenity-pill span { font-size: 14px; font-weight: 500; color: #475569; }

    .brochure-box {
        background: linear-gradient(135deg, #46bbe5, #99d2e7);
        color: black;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
    }
    .btn-download-sm {
        background: white;
        color: #46bbe5;
        padding: 8px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        margin-top: 15px;
    }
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
<?php include 'header.php'; ?>
<section class="parallax-expertise">
    <div class="parallax-bg"></div> <div class="parallax-overlay"></div>
    
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-8 text-center parallax-content">
                <span class="badge-expertise">Properties</span>
                <h2 class="display-5 fw-bold text-white mt-3">Find Your Next Move</h2>
                <p class="lead text-white-50">
                 From consultation to keys—we’re with you at every step.
                </p>
              
            </div>
        </div>
    </div>
</section>
<div class="container main-container"style="margin-top:50px">
    <div class="property-card-ultra">
        <div class="row g-0">
            <div class="col-lg-6">
                <div class="slider-container">
                    <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php 
                            $active = true;
                            for($i=1; $i<=4; $i++): 
                                $img = "img".$i;
                                if(!empty($data[$img])): 
                            ?>
                                <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
                                    <img src="uploads/<?php echo $data[$img]; ?>" alt="Property">
                                </div>
                            <?php $active = false; endif; endfor; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="content-box">
                    <span class="loc-tag"><i class="bi bi-geo-alt me-1"></i> <?php echo $data['location_name']; ?></span>
                    <h1 class="prop-title"><?php echo $data['title']; ?></h1>
                    
                    <div class="stats-grid">
                        <div>
                            <span class="stat-label">Configuration</span>
                            <span class="stat-val"><?php echo $data['property_count']; ?></span>
                        </div>
                        <div>
                            <span class="stat-label">Starting Price</span>
                            <span class="stat-val text-primary"><?php echo $data['price']; ?></span>
                        </div>
                    </div>

                    <p class="text-muted small">This property offers a premium lifestyle with world-class infrastructure and seamless connectivity to major hubs.</p>

                   <div class="action-group">
    <a href="contact.php" class="btn-sleek-dark text-decoration-none">
        <i class="bi bi-headset me-2"></i> Contact Expert
    </a>

    <a href="https://wa.me/919175751267?text=I am interested in <?php echo $data['title']; ?>" 
       target="_blank" 
       class="btn-sleek-wa text-decoration-none">
        <i class="bi bi-whatsapp"></i>
    </a>
</div>
                </div>
            </div>
        </div>

        <div class="row g-0 p-4" style="background: #fafafb; border-top: 1px solid #f1f5f9;">
            <div class="col-lg-8 p-3">
                <h5 class="fw-bold mb-4">Prime Amenities</h5>
                <div class="row">
                    <?php 
                    if(!empty($data['amenities'])){
                        $items = explode(",", $data['amenities']); 
                        foreach($items as $item) {
                            echo "
                            <div class='col-md-4 col-6'>
                                <div class='amenity-pill'>
                                    <i class='bi bi-check-circle-fill'></i>
                                    <span>" . trim($item) . "</span>
                                </div>
                            </div>";
                        }
                    }
                    ?>
                </div>
            </div>
            
            <div class="col-lg-4 p-3">
                <div class="brochure-box shadow-sm">
                    <i class="bi bi-file-earmark-pdf fs-2"></i>
                    <h6 class="mt-2 fw-bold">Project Brochure</h6>
                    <p class="small opacity-75">Get the complete project details and floor plans.</p>
                    <?php if(!empty($data['brochure'])): ?>
                        <a href="uploads/<?php echo $data['brochure']; ?>" class="btn-download-sm" download>
                            DOWNLOAD NOW
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>