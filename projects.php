<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>daUNIFY | Property & Investment</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
   
</head>
<body>
    <div class="cursor-dot"></div>
<div class="cursor-outline"></div>
<style>
    .cursor-dot,
.cursor-outline {
    pointer-events: none;
    position: fixed;
    top: 0;
    left: 0;
    transform: translate(-50%, -50%);
    border-radius: 50%;
    z-index: 9999;
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.cursor-dot {
    width: 8px;
    height: 8px;
    background-color: #f37321; /* Your Brand Orange */
}

.cursor-outline {
    width: 40px;
    height: 40px;
    border: 2px solid #0087cb; /* Your Brand Blue */
    transition: all 0.15s ease-out; /* Slight delay for "fluid" feel */
}

/* Hover State Animation */
.cursor-active .cursor-outline {
    transform: translate(-50%, -50%) scale(1.5);
    background-color: rgba(0, 135, 203, 0.1);
    border-color: transparent;
}

.cursor-active .cursor-dot {
    transform: translate(-50%, -50%) scale(0.5);
}     .parallax-expertise {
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
                <span class="badge-expertise">Our Projects</span>
                <h2 class="display-5 fw-bold text-white mt-3">Explore Projects By Locality</h2>
                <p class="lead text-white-50">
                A curated selection of Pune's most premium residential destinations.
                </p>
              
            </div>
        </div>
    </div>
</section>
 
 <?php
// 1. Database connection include karein
include 'db.php'; 

// 2. Localities fetch karne ki query
$loc_query = "SELECT * FROM localities_projects ORDER BY id DESC";
$loc_result = mysqli_query($conn, $loc_query);
?>

<section class="beyond-locality">
    <div class="container">
       <div class="section-top-bar reveal">
    <div class="section-header-centered">
        <div class="faint-bg-text"></div>
        
      
        <div class="search-wrapper">
            <div class="search-bar-modern">
                <input type="text" id="localitySearch" placeholder="Find your neighborhood..." onkeyup="filterLocalities()">
                <button class="search-btn">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>
    </div>
</div>

        <div class="beyond-grid" id="localityGrid">
            
            <?php 
            if(mysqli_num_rows($loc_result) > 0) {
                while($row = mysqli_fetch_assoc($loc_result)) {
                    // Description ko chota karne ke liye logic (agar description badi ho)
                    $short_desc = (strlen($row['location_description']) > 80) ? substr($row['location_description'], 0, 80) . "..." : $row['location_description'];
            ?>
                
                <div class="beyond-card reveal" data-name="<?php echo $row['location_name']; ?>">
                    <div class="image-box">
                        <img src="uploads/<?php echo $row['img1']; ?>" alt="<?php echo $row['location_name']; ?>" onerror="this.src='https://images.unsplash.com/photo-1582407947304-fd86f028f716?auto=format&fit=crop&w=800'">
                        
                        <div class="overlay-info">
                            <span class="count"><?php echo $row['property_count']; ?></span>
                            <h3><?php echo $row['location_name']; ?></h3>
                        </div>
                    </div>
                    <div class="content-box">
                        <p><?php echo $short_desc; ?></p>
                        <a href="locality-details.php?id=<?php echo $row['id']; ?>" class="view-btn">View Collection <span>→</span></a>
                    </div>
                </div>

            <?php 
                }
            } else {
                echo "<p class='text-center w-100'>No localities found in database.</p>";
            }
            ?>

        </div>
    </div>
</section>

<script>
function filterLocalities() {
    let input = document.getElementById('localitySearch').value.toLowerCase();
    let cards = document.getElementsByClassName('beyond-card');

    for (let i = 0; i < cards.length; i++) {
        let name = cards[i].getAttribute('data-name').toLowerCase();
        if (name.includes(input)) {
            cards[i].style.display = "";
        } else {
            cards[i].style.display = "none";
        }
    }
}
</script>

<style>
:root {
    --da-blue: #0087cb;
    --da-orange: #f37321;
    --text-main: #2c3e50;
    --text-light: #7f8c8d;
    --bg-gray: #fcfcfc;
}

.beyond-locality { padding: 68px 0; background: var(--bg-gray); font-family: 'Inter', sans-serif; overflow: hidden; margin-top:-100px; }
.container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
.section-top-bar {
    text-align: center;
    padding: 60px 20px;
}

.section-header-centered {
    position: relative;
    max-width: 800px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center; /* Centers everything horizontally */
}

/* Background "Projects" Text */
.faint-bg-text {
    position: absolute;
    top: -20px;
    font-size: 5rem;
    font-weight: 900;
    color: rgba(0, 0, 0, 0.03); /* Very subtle */
    text-transform: uppercase;
    z-index: -1;
    letter-spacing: 10px;
}

.section-header-centered h2 {
    font-size: 2.5rem;
    color: #222;
    font-weight: 800;
    margin-bottom: 10px;
}

.section-header-centered p {
    color: #666;
    font-size: 1.1rem;
    margin-bottom: 30px; /* Space before search bar */
}

/* Search Container */
.search-wrapper {
    width: 100%;
    max-width: 500px; /* Limits search bar width */
}

.search-bar-modern {
    display: flex;
    background: #fff;
    padding: 8px 8px 8px 20px;
    border-radius: 50px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #eee;
    transition: all 0.3s ease;
}

.search-bar-modern:focus-within {
    box-shadow: 0 15px 35px rgba(0, 135, 203, 0.15);
    border-color: #0087cb; /* Logo Blue */
}

.search-bar-modern input {
    border: none;
    outline: none;
    width: 100%;
    font-size: 1rem;
    color: #444;
}

.search-btn {
    background: #f37321; /* Logo Orange */
    color: white;
    border: none;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: transform 0.2s ease;
}

.search-btn:hover {
    transform: scale(1.05);
    background: #d65d12;
}

/* Responsive */
@media (max-width: 768px) {
    .faint-bg-text { font-size: 3rem; top: 0; }
    .section-header-centered h2 { font-size: 1.8rem; }
}
.sub-title { color: var(--da-orange); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 0.8rem; position: relative; z-index: 1; }
.section-header h2 { font-size: 2.6rem; color: black; margin: 10px 0; font-weight: 800; position: relative; z-index: 1; }
.section-header p { position: relative; z-index: 1; color: var(--text-light); }

.filter-controls {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 20px;
    flex: 1;
}

.search-bar-modern {
    display: flex;
    background: #fff;
    padding: 8px 8px 8px 25px;
    border-radius: 100px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    width: 100%;
    max-width: 490px;
    border: 1px solid #eee;
}

.search-bar-modern input { border: none; outline: none; width: 100%; font-size: 0.9rem; }
.search-btn { background: var(--da-blue); border: none; width: 38px; height: 38px; border-radius: 50%; color: white; cursor: pointer; }

.filter-chips { display: flex; gap: 10px; flex-wrap: wrap; justify-content: flex-end; }
.chip {
    padding: 8px 18px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 50px;
    cursor: pointer;
    font-size: 0.85rem;
    transition: 0.3s;
}
.chip.active, .chip:hover { background: var(--da-blue); color: #fff; border-color: var(--da-blue); }

/* Grid logic - Single card will not stretch */
.beyond-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    justify-content: start;
}

.beyond-card {
    background: #fff;
    border-radius: 20px;
    padding: 15px;
    transition: 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    border-top:2px solid var(--da-orange);
    border-right: 4px solid var(--da-orange);
}

.beyond-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    border-color: #eee;
}

.image-box {
    position: relative;
    height: 280px;
    border-radius: 15px;
    overflow: hidden;
    margin-bottom: 15px;
}

.image-box img { width: 100%; height: 100%; object-fit: cover; transition: 0.8s; }
.beyond-card:hover .image-box img { transform: scale(1.1); }

.overlay-info {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 20px;
    background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
    color: #fff;
}

.overlay-info h3 { font-size: 1.6rem; margin: 5px 0 0; font-weight: 700; }
.count { background: var(--da-orange); padding: 3px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 600; }

/* Content & Hidden View Button */
.content-box { padding: 0 10px 10px; }
.content-box p { color: var(--text-light); line-height: 1.5; margin-bottom: 20px; }

.view-btn {
    display: inline-flex;
    align-items: center;
    background: var(--da-blue);
    color: #fff !important;
    text-decoration: none;
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.9rem;
    opacity: 0; /* Hidden initially */
    transform: translateY(15px);
    transition: 0.4s ease;
}

.beyond-card:hover .view-btn {
    opacity: 1;
    transform: translateY(0);
}

.view-btn:hover { background: var(--da-orange); }
.view-btn span { margin-left: 10px; transition: 0.3s; }
.view-btn:hover span { transform: translateX(5px); }

/* Reveal Animation */
.reveal { opacity: 0; transform: translateY(30px); transition: 0.8s ease-out; }
.reveal.active { opacity: 1; transform: translateY(0); }

@media (max-width: 992px) {
    .section-top-bar { flex-direction: column; align-items: flex-start; }
    .filter-controls { align-items: flex-start; width: 100%; }
    .filter-chips { justify-content: flex-start; }
    .faint-bg-text { font-size: 3.5rem; top: -25px; }
}
</style>

<script>
function filterLocalities() {
    let input = document.getElementById('localitySearch').value.toLowerCase();
    let cards = document.getElementsByClassName('beyond-card');
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));

    for (let i = 0; i < cards.length; i++) {
        let name = cards[i].getAttribute('data-name').toLowerCase();
        if (name.includes(input)) {
            cards[i].style.display = "block";
            setTimeout(() => { cards[i].classList.add('active'); }, 10);
        } else {
            cards[i].style.display = "none";
        }
    }
}

function chipFilter(locality) {
    let cards = document.getElementsByClassName('beyond-card');
    let chips = document.querySelectorAll('.chip');
    
    chips.forEach(c => {
        c.classList.remove('active');
        if(c.innerText.toLowerCase() === locality.toLowerCase() || (locality === 'all' && c.innerText === 'All')) {
            c.classList.add('active');
        }
    });

    for (let i = 0; i < cards.length; i++) {
        let name = cards[i].getAttribute('data-name');
        if (locality === 'all' || name === locality) {
            cards[i].style.display = "block";
            setTimeout(() => { cards[i].classList.add('active'); }, 10);
        } else {
            cards[i].style.display = "none";
        }
    }
}

function revealOnScroll() {
    var reveals = document.querySelectorAll(".reveal");
    for (var i = 0; i < reveals.length; i++) {
        var windowHeight = window.innerHeight;
        var elementTop = reveals[i].getBoundingClientRect().top;
        if (elementTop < windowHeight - 100) {
            reveals[i].classList.add("active");
        }
    }
}

window.addEventListener("scroll", revealOnScroll);
window.addEventListener("load", revealOnScroll);
</script>

<!--  -->
<br><bR>.
    <!-- footer -->
<?php include 'footer.php'; ?>


<!--  -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
 
<script>
    const cursorDot = document.querySelector(".cursor-dot");
const cursorOutline = document.querySelector(".cursor-outline");

window.addEventListener("mousemove", function (e) {
    const posX = e.clientX;
    const posY = e.clientY;

    // Direct follow for the dot
    cursorDot.style.left = `${posX}px`;
    cursorDot.style.top = `${posY}px`;

    // Outline follow with slight lag (handled by CSS transition)
    cursorOutline.style.left = `${posX}px`;
    cursorOutline.style.top = `${posY}px`;
});

// Add expansion effect on links and buttons
const interactables = document.querySelectorAll("a, button, .social-icon, .marker-icon, input");

interactables.forEach((el) => {
    el.addEventListener("mouseenter", () => {
        document.body.classList.add("cursor-active");
    });
    el.addEventListener("mouseleave", () => {
        document.body.classList.remove("cursor-active");
    });
});
</script>
</body>
</html>