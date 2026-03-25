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
}
</style>

    <!--  -->
<!--  -->
<?php
// Database Connection (Agar pehle se upar include nahi kiya hai)
include 'header.php'?>
<div class="slider" id="slider">

  <!-- SLIDE 1 -->
  <div class="slide active" style="background-image: url('img/slider_img1.jpg');">
    <div class="overlay"></div>
    <div class="content">
      <h1>Find Your Perfect Property in Pune</h1>
      <p>Discover verified homes, top projects, and smart investments—all in one place.</p>
     
         <div class="nav-cta-wrapper">
                        <a href="about.php" class="btn-modern-cta1">
                            <span>Now More</span>
                            <div class="icon-circle"><i class="bi bi-arrow-up-right"></i></div>
                        </a>
                    </div>
    </div>
  
  </div>

  <!-- SLIDE 2 -->
  <div class="slide" style="background-image: url('img/slider_img2.jpg');">
    <div class="overlay"></div>
    <div class="content">
      <h1>Smart Investments Start with the Right Guidance</h1>
      <p>We help you choose properties with clarity, insights, and long-term value.</p>
      
        <div class="nav-cta-wrapper">
                        <a href="project.php" class="btn-modern-cta1">
                            <span>Explore Projects</span>
                            <div class="icon-circle"><i class="bi bi-arrow-up-right"></i></div>
                        </a>
                    </div>
    </div>
 
  </div>

  <!-- SLIDE 3 -->
  <div class="slide" style="background-image: url('img/slider_img3.jpg');">
    <div class="overlay"></div>
    <div class="content">
      <h1>Your Journey to the Perfect Home Starts Here</h1>
      <p>From search to success, we guide you at every step of your property journey.</p>
        <div class="nav-cta-wrapper">
                        <a href="contact.php" class="btn-modern-cta1">
                            <span>Connect With us</span>
                            <div class="icon-circle"><i class="bi bi-arrow-up-right"></i></div>
                        </a>
                    </div>
    </div>

  </div>

  <!-- DOTS -->
  <div class="dots">
    <span class="dot active"></span>
    <span class="dot"></span>
    <span class="dot"></span>
  </div>

  
</div><script>
const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");
const slider = document.getElementById("slider");
const prev = document.querySelector(".prev");
const next = document.querySelector(".next");

let current = 0;
let interval;

// SHOW SLIDE
function showSlide(index) {
  slides.forEach((slide, i) => {
    slide.classList.remove("active");
    dots[i].classList.remove("active");
  });

  slides[index].classList.add("active");
  dots[index].classList.add("active");
  current = index;
}

// AUTO SLIDER
function startSlider() {
  stopSlider();

  interval = setInterval(() => {
    current = (current + 1) % slides.length;
    showSlide(current);
  }, 4000); // ✅ better timing
}

// STOP
function stopSlider() {
  clearInterval(interval);
}

// HOVER STOP
slider.addEventListener("mouseenter", stopSlider);
slider.addEventListener("mouseleave", startSlider);

// DOT CLICK
dots.forEach((dot, index) => {
  dot.addEventListener("click", () => {
    showSlide(index);
    startSlider();
  });
});

// PREV
prev.addEventListener("click", () => {
  current = (current - 1 + slides.length) % slides.length;
  showSlide(current);
  startSlider();
});

// NEXT
next.addEventListener("click", () => {
  current = (current + 1) % slides.length;
  showSlide(current);
  startSlider();
});

// INIT
startSlider();
</script>

<style>
    /* SLIDER BASE */
.slider {
  position: relative;
  height: 100vh;
  overflow: hidden;
}

/* 🔥 IMAGE + CONTENT SYNC ANIMATION */
.slide {
  position: absolute;
  width: 100%;
  height: 100%;
  background-size: 110%;
  background-position: center;

  opacity: 0;
  transform: scale(1.2);
  transition: all 1.2s ease;
}

.slide.active {
  opacity: 1;
  transform: scale(1); /* parallax zoom */
  z-index: 1;
}

/* OVERLAY */
.overlay {
  position: absolute;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.55);
}

/* CONTENT */
.content {
  position: absolute;
  top: 60%;
  left: 8%;
  transform: translateY(-50%);
  color: #fff;
  max-width: 600px;

  opacity: 0;
  transition: all 1.2s ease;
}

/* 🔥 SYNC WITH IMAGE */
.slide.active .content {
  opacity: 1;
  transform: translateY(-50%) translateY(0);
}

/* TEXT */
.content h1 {
  font-size: 48px;
  margin-bottom: 15px;
}

.content p {
  font-size: 18px;
  margin-bottom: 20px;
}

/* BUTTON */
.btn-modern-cta1 {
  background: #000;
  color: white;
  text-decoration: none;
  padding: 8px 16px;
  border-radius: 50px;
  display: inline-flex;
  align-items: center;
  width: fit-content;
  font-weight: 600;
  font-size: 0.9rem;
  transition: all 0.3s ease;
}


.btn-modern-cta1 .icon-circle {
    background: var(--brand-orange);
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-left: 15px;
    transition: transform 0.3s ease;
}

.btn-modern-cta1:hover {
   
    background:#0087cb;
    transform: translateY(-2px);
    color: white;
}

.btn-modern-cta1:hover .icon-circle {
    transform: rotate(45deg);
}


/* DOTS */
.dots {
  position: absolute;
  bottom: 30px;
  right: 8%;
  z-index: 10;
}

.dot {
  height: 12px;
  width: 12px;
  margin: 5px;
  background: rgba(255,255,255,0.6);
  border-radius: 50%;
  display: inline-block;
  cursor: pointer;
}

.dot.active {
  background: #ff6a00;
}

/* RESPONSIVE */
@media(max-width:768px) {
  .content h1 {
    font-size: 28px;
  }
  .content p {
    font-size: 14px;
  }
}
@media(max-width:768px) {

  /* SLIDER HEIGHT FIX */
  .slider {
    height: 80vh;
  }

  .slide {
    background-size: cover;
  }

  /* CONTENT CENTER FIX */
  .content {
    top: 50%;
    left: 5%;
    right: 5%;
    transform: translateY(-50%);
    max-width: 100%;
    text-align: left;
  }

  /* HEADING */
  .content h1 {
    font-size: 24px;
    line-height: 1.3;
    margin-bottom: 10px;
  }

  /* SUBTEXT */
  .content p {
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 15px;
  }

  /* BUTTON */
  .btn-modern-cta1 {
    font-size: 13px;
    padding: 6px 14px;
  }

  .btn-modern-cta1 .icon-circle {
    width: 28px;
    height: 28px;
    margin-left: 10px;
  }

  /* DOTS CENTER */
  .dots {
    right: 50%;
    transform: translateX(50%);
    bottom: 15px;
  }

  .dot {
    width: 10px;
    height: 10px;
  }

}
</style>
    <!-- featured  -->
<?php
// Database Connection (Agar pehle se upar include nahi kiya hai)
include 'db.php'; 

// Fetch Properties
$query = "SELECT * FROM featured_properties ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<section class="featured-section">
    <div class="header-text">
        <h1 data-back="">Premium Featured Properties</h1>
        <p>Modern luxury living, redefined across the globe.</p>
    </div>

    <div class="main-slider-container">
        <div class="mobile-nav-wrapper">
            <button class="nav-btn prev-btn">❮</button>
            <button class="nav-btn next-btn">❯</button>
        </div>

        <div class="slider-wrapper">
            <div class="slider-track" id="sliderTrack">
                <?php 
                if(mysqli_num_rows($result) > 0) {
                    // Sirf utne hi cards banenge jitna database mein data hai
                    while($row = mysqli_fetch_assoc($result)) {
                        
                        // Aapka original background color logic
                        $bg_colors = ['bg-blue', 'bg-orange', 'bg-pink'];
                        static $color_index = 0;
                        $current_bg = $bg_colors[$color_index % 3];
                        $color_index++;
                ?>
                <div class="card <?php echo $current_bg; ?>">
                    <div class="card-image">
                        <img src="uploads/<?php echo $row['img1']; ?>" alt="Prop">
                    </div>
                    <div class="card-content">
                        <h3><?php echo $row['title']; ?> <span class="tag"><?php echo $row['location_name']; ?></span></h3>
                      
                        <p class="property-meta">
                            <span class="meta-item">
                                <i class="bi bi-house-door-fill"></i> <?php echo $row['property_count']; ?>
                            </span>
                            <span class="separator">|</span>
                            <span class="meta-item">
                                <i class="bi bi-fullscreen"></i> <?php echo $row['price']; ?>
                            </span>
                        </p>
                        
                        <div class="hover-overlay">
                            <a href="property-details.php?id=<?php echo $row['id']; ?>" class="view-more" style="text-decoration:none; display:inline-block;    padding: 8px 15px;; text-align:center;">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php 
                    }
                } else {
                    echo "<p style='color:white; text-align:center; width:100%;'>No properties added yet.</p>";
                }
                ?>
            </div>
        </div>
    </div>
</section>

<style>
.property-meta {
    display: flex;
    align-items: center;
    gap: 15px;
    color: #555; /* Neutral text color */
    font-size: 0.95rem;
    font-weight: 500;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Icon specific styling */
.meta-item i {
    color: var(--da-blue); /* Your brand blue */
    font-size: 1.1rem;
    transition: 0.3s ease;
}

/* Hover Effect: Icons turn orange and shift slightly */
.property-meta:hover i {
    color: var(--da-orange);
    transform: translateY(-2px);
}

.separator {
    color: #ddd;
    font-weight: 300;
}
.header-text {
    position: relative;
    padding: 60px 0 40px;
    text-align: center;
    overflow: visible; /* Back text bahar na kate */
}

.header-text h1 {
    font-size: 3rem; /* Main font size */
    font-weight: 700;
    color: #1a1a1a;
 
    position: relative;
    z-index: 2;
    letter-spacing: 2px;
    margin: 0;
}

/* Back Faint Text Logic */
.header-text h1::before {
    content: attr(data-back); /* HTML se word uthayega */
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -65%); /* Bilkul center mein align */
    font-size: 7rem; /* Piche ka font bada hoga */
    font-weight: 900;
    color: rgba(0, 0, 0, 0.04); /* Bahut halka color (Faint) */
    z-index: -1; /* Heading ke piche */
    letter-spacing: 15px;
    white-space: nowrap;
    pointer-events: none; /* Mouse selection block na kare */
}

/* Red Accent Line under heading */
.header-text h1::after {
    content: '';
    display: block;
    width: 60px;
    height: 4px;
    background: #e63946;
    margin: 15px auto 0;
    border-radius: 10px;
}

.header-text p {
    font-size: 1.1rem;
    color: #666;
    max-width: 500px;
    margin: 20px auto 0;
    font-weight: 400;
    line-height: 1.6;
}

/* Responsive for Mobile */
@media (max-width: 768px) {
    .header-text h1 { font-size: 2rem; }
    .header-text h1::before { 
        font-size: 4rem; 
        letter-spacing: 5px;
        transform: translate(-50%, -50%); 
    }
}
.featured-section {
    background: #fdfdfd;
    padding: 100px 0;
    overflow: hidden;
    margin-top: -67px;
}

.header-text {
    margin-bottom: 50px;
    text-align: center;
}

.header-text h1 {
    font-size: 2.8rem;
    font-weight: 700;
    color: var(--text-dark);
    letter-spacing: -1px;
    margin-bottom: 10px;
}

.header-text p {
    color: var(--text-light);
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto;
}

/* Slider Container */
.main-slider-container {
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    width: 100%;
}

.slider-wrapper {
    width: 100%;
    max-width: 1300px;
    padding: 40px 0;
    cursor: grab;
    margin-top: -48px;
}

.slider-track {
    display: flex;
    gap: 40px;
    will-change: transform;
    transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
}

/* Card Styling */
.card {
    min-width: 340px;
    background: var(--card-bg);
    border-radius: 35px;
    box-shadow: 0 15px 35px var(--shadow);
    overflow: hidden;
    position: relative;
    transition: all 0.6s cubic-bezier(0.22, 1, 0.36, 1);
    opacity: 0.4;
    transform: scale(0.85);
    border: 1px solid rgba(0,0,0,0.05);    
    clip-path: ellipse(135% 100% at 50% 100%);
}

/* Active Card (The Center One) */
.card.active {
    opacity: 1;
    transform: scale(1.08);
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
    z-index: 10;
}

/* Image Section with Curve */
.card-image {
    height: 300px;
    position: relative;
    background: #eee;
    overflow: hidden;
    clip-path: ellipse(135% 100% at 50% 100%);
}

.card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}

.card:hover .card-image img {
    transform: scale(1.1);
}

/* Content Section */
.card-content {
    padding: 35px;
    text-align: left;
    position: relative;
}

.card-content h3 {
    font-size: 1.4rem;
    color: var(--text-dark);
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.tag {
    background: rgba(230, 57, 70, 0.1);
    color: var(--accent);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
}

.card-content p {
    color: var(--text-light);
    font-size: 1rem;
    font-weight: 400;
    letter-spacing: 0.5px;
}

/* Hover Overlay - Creative Glassmorphism */
.hover-overlay {
    position: absolute;
    inset: 0;
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.4s ease;
    z-index: 2;
}

.card:hover .hover-overlay {
    opacity: 1;
}

.view-more {
  background: var(--da-blue);
    color: #fff !important;
    text-decoration: none;
      padding: 8px 15px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.9rem;
    border: none;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transform: translateY(30px);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.card:hover .view-more {
    transform: translateY(0);
}

.view-more:hover {
   background: var(--da-orange);
    transform: scale(1.05);
   
}

/* Navigation Buttons */
.nav-btn {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    border: none;
    background: white;
    color: var(--text-dark);
    font-size: 1.5rem;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: 0.3s all ease;
    z-index: 20;
    display: flex;
    align-items: center;
    justify-content: center;
}

.nav-btn:hover {
    background: var(--accent);
    color: white;
    transform: scale(1.1);
    box-shadow: 0 15px 30px rgba(230, 57, 70, 0.3);
}

.prev-btn { position: absolute; left: 30px; }
.next-btn { position: absolute; right: 30px; }

/* Responsive Adjustments */
@media (max-width: 768px) {
    .card { min-width: 300px; }
    .header-text h1 { font-size: 2rem; }
    .nav-btn { width: 50px; height: 50px; }
}
@media (max-width: 768px) {
    .featured-section {
        padding: 50px 15px; /* Kam padding mobile ke liye */
    }

    /* Heading Adjustment */
    .header-text h1 {
        font-size: 1.8rem !important; /* Choti heading */
        padding: 0 10px;
    }

    .header-text h1::before {
        font-size: 3.5rem !important; /* Back text bhi chota */
        letter-spacing: 5px;
        transform: translate(-50%, -50%);
    }

    .header-text p {
        font-size: 0.95rem;
        padding: 0 20px;
    }

    /* Slider Wrapper Adjustment */
    .slider-wrapper {
        padding: 20px 0 60px 0; /* Niche space buttons ke liye */
        overflow: visible;
         margin-top: 0px;
    }

    .slider-track {
        gap: 15px; /* Mobile par gap kam */
    }

    /* Card Scaling for Mobile */
    .card {
        min-width: 280px; /* Chota card width */
        border-radius: 25px;
        opacity: 1; /* Mobile par sabhi cards thode visible rakhein */
        transform: scale(0.9);
    }

    .card.active {
        transform: scale(1); /* Active card thoda bada */
    }

    .card-image {
        height: 200px; /* Image height kam */
    }

    .card-content {
        padding: 20px;
    }

    /* Navigation Buttons - Mobile optimized */
    .main-slider-container {
        flex-direction: column; /* Buttons niche lane ke liye */
    }

    .nav-btn {
        width: 45px;
        height: 45px;
        font-size: 1.2rem;
        position: static; /* Position absolute hata di */
        margin: 0 10px;
    }

    /* Buttons ko ek line mein niche lane ke liye container */
    .mobile-nav-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 20px;
        width: 100%;
    }
    
    .prev-btn, .next-btn {
        position: static !important;
        transform: none !important;
    }
}
</style>
<script>
const track = document.getElementById('sliderTrack');
const cards = Array.from(track.children);
const nextBtn = document.querySelector('.next-btn');
const prevBtn = document.querySelector('.prev-btn');

// 1. Clone cards to create infinite loop (Front and Back)
cards.forEach(card => {
    const cloneLast = card.cloneNode(true);
    const cloneFirst = card.cloneNode(true);
    track.appendChild(cloneLast); // Add to end
    track.insertBefore(cloneFirst, track.firstChild); // Add to start
});

const allCards = Array.from(track.children);
let cardCount = cards.length;
let index = cardCount; // Start from the first real card
let isTransitioning = false;

function updateSlider(smooth = true) {
    track.style.transition = smooth ? 'transform 0.6s cubic-bezier(0.25, 1, 0.5, 1)' : 'none';
    
    // Manage Active Class
    allCards.forEach(c => c.classList.remove('active'));
    allCards[index].classList.add('active');

    const cardWidth = cards[0].offsetWidth + 30; // 30 is gap
    const offset = (index * cardWidth) - (track.parentElement.offsetWidth / 2) + (cardWidth / 2);
    track.style.transform = `translateX(-${offset}px)`;
}

// Logic to snap back without animation
track.addEventListener('transitionend', () => {
    isTransitioning = false;
    
    // If reached the cloned set at the end, snap back to real start
    if (index >= cardCount * 2) {
        index = cardCount;
        updateSlider(false);
    }
    // If reached the cloned set at the beginning, snap back to real end
    if (index < cardCount) {
        index = cardCount * 2 - 1;
        updateSlider(false);
    }
});

function moveNext() {
    if (isTransitioning) return;
    isTransitioning = true;
    index++;
    updateSlider();
}

function movePrev() {
    if (isTransitioning) return;
    isTransitioning = true;
    index--;
    updateSlider();
}

// Buttons
nextBtn.addEventListener('click', () => { clearInterval(autoPlay); moveNext(); });
prevBtn.addEventListener('click', () => { clearInterval(autoPlay); movePrev(); });

// Auto Play
let autoPlay = setInterval(moveNext, 4000);

// Init
window.addEventListener('resize', () => updateSlider(false));
updateSlider(false);
</script>
<!--  -->
<!-- why choose --><section class="daunify-grid-section" style="margin-top:-90px" >
    <div class="container" style="margin-top:-70px">
        <div class="header-text">
            <h1 data-back="DAUNIFY">Why Choose DAUNIFY Realty</h1>
            <p>We deliver clarity, confidence, and complete peace of mind in Pune's real estate market.</p>
        </div>

        <div class="prism-grid">
            <div class="prism-card reveal" style="--accent: var(--logo-blue);">
                <div class="card-inner">
                 <center>
                       <div class="icon-box">
                        <i class="bi bi-shield-check"></i>
                    </div>
                 </center>
                    <h3>Client-Centric Approach</h3>
                    <p>Your goals are at the core of everything we do. We understand your needs without pressure.</p>
                    <div class="tags">
                        <span>Personalized</span>
                        <span>Goal-Oriented</span>
                    </div>
                </div>
            </div>

            <div class="prism-card reveal" style="--accent: var(--logo-blue);">
                <div class="card-inner">
                   <center>
                     <div class="icon-box">
                        <i class="bi bi-search"></i>
                    </div>
                   </center>
                    <h3>Complete Transparency</h3>
                    <p>Honest conversations from pricing to project insights at every step of your journey.</p>
                    <div class="tags">
                        <span>Verified Price</span>
                        <span>Upfront Info</span>
                    </div>
                </div>
            </div>

            <div class="prism-card reveal" style="--accent: var(--logo-blue);">
                <div class="card-inner">
                  <center>
                      <div class="icon-box">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                  </center>
                    <h3>Strong Local Expertise</h3>
                    <p>Deep knowledge of Pune’s market helps us identify locations aligned with your vision.</p>
                    <div class="tags">
                        <span>Pune Market</span>
                        <span>Strategic Map</span>
                    </div>
                </div>
            </div>

            <div class="prism-card reveal" style="--accent: var(--logo-blue);">
                <div class="card-inner">
                   <center> <div class="icon-box">
                        <i class="bi bi-buildings-fill"></i>
                    </div></center>
                    <h3>Trusted Network</h3>
                    <p>We work exclusively with reputed developers to ensure high standards of quality.</p>
                    <div class="tags">
                        <span>Verified Only</span>
                        <span>Quality Check</span>
                    </div>
                </div>
            </div>

            <div class="prism-card reveal" style="--accent: var(--logo-blue);">
                <div class="card-inner">
                   <center>
                     <div class="icon-box">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                   </center>
                    <h3>Value-Driven Deals</h3>
                    <p>Exclusive pricing and maximum ROI vision through our strong industry relationships.</p>
                    <div class="tags">
                        <span>Best Price</span>
                        <span>High ROI</span>
                    </div>
                </div>
            </div>

            <div class="prism-card reveal" style="--accent: var(--logo-blue);">
                <div class="card-inner">
                  <center>
                      <div class="icon-box">
                        <i class="bi bi-rocket-takeoff-fill"></i>
                    </div>
                  </center>
                    <h3>End-to-End Support</h3>
                    <p>From selection to possession, we manage the entire process for a stress-free experience.</p>
                    <div class="tags">
                        <span>Seamless</span>
                        <span>Documentation</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    :root {
    --logo-orange: #f37321;
    --logo-blue: #0087cb;
    --logo-dark: #222222;
    --logo-red: #a31e22;
    --bg-light: #f8fbff;
}

.daunify-grid-section {
    padding: 80px 0;
    background-color: var(--bg-light);
    font-family: 'Poppins', sans-serif;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.prism-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.prism-card {
    position: relative;
    height: 100%;
    transition: transform 0.4s ease, opacity 0.6s ease;
    opacity: 0;
    transform: translateY(30px);
}

.prism-card.active {
    opacity: 1;
    transform: translateY(0);
}

.card-inner {
    background: #ffffff;
    padding: 40px 30px;
    border-radius: 20px;
    height: 100%;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border-bottom: 6px solid var(--accent);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.prism-card:hover .card-inner {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.icon-box {
    width: 60px;
    height: 60px;
    background: var(--accent);
    color: white;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 25px;
    transition: transform 0.3s ease;
}

.prism-card:hover .icon-box {
    transform: rotateY(180deg);
}

.card-inner h3 {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--logo-dark);
    margin-bottom: 15px;
    text-align:center;
}

.card-inner p {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 20px;
    flex-grow: 1;
    text-align:center;
}

.tags {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  align-items: center;
    justify-content: center;
}

.tags span {
    font-size: 0.75rem;
    font-weight: 600;
    background: #f0f0f0;
    color: var(--logo-dark);
    padding: 5px 12px;
    border-radius: 50px;
    transition: all 0.3s ease;
}

.prism-card:hover .tags span {
    background: var(--accent);
    color: white;
}

/* Header styling similar to your original */
.header-text { text-align: center; margin-bottom: 40px; }
.header-text h1 { font-weight: 800; color: var(--logo-dark); position: relative; }

@media (max-width: 768px) {
    .prism-grid { grid-template-columns: 1fr; }
}
    </style>
    <script>
        const observerOptions = { threshold: 0.1 };

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, observerOptions);

document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        </script>
<!--  -->
<!-- projects --><?php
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
        
        <h2>Explore Projects By Locality</h2>
        <p>A curated selection of Pune's most premium residential destinations.</p>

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
<!-- contact -->
<section class="cta-parallax-section">
    <div class="parallax-bg"></div>
    <div class="overlay"></div>

    <div class="container">
        <div class="cta-grid">
            
            <div class="cta-content reveal">
                <span class="badge">Limited Opportunity</span>
                <h2>Ready to Find Your <br><span>Dream Home?</span></h2>
                <p>Schedule a private site visit today and get exclusive early-bird pricing on premium Pune properties.</p>
                <ul class="benefit-list">
                    <li><i class="check-icon">✓</i> Free Consultation</li>
                    <li><i class="check-icon">✓</i> Zero Brokerage</li>
                    <li><i class="check-icon">✓</i> Instant Brochure on WhatsApp</li>
                </ul>
            </div>

            <div class="cta-form-card reveal">
                <div class="form-header">
                    <h3>Quick Inquiry</h3>
                    <p>Expect a callback within 30 mins</p>
                </div>
                
                <form id="leadForm" action="#" method="POST">
                    <div class="input-group">
                        <input type="text" id="name" required placeholder="Full Name">
                        <label for="name">Full Name</label>
                    </div>

                    <div class="input-group">
                        <input type="tel" id="phone" required placeholder="Phone Number">
                        <label for="phone">Phone Number</label>
                    </div>

                    <div class="input-group">
                        <select id="interest">
                            <option value="" disabled selected>Interested In?</option>
                            <option value="2bhk">Luxury 2 BHK</option>
                            <option value="3bhk">Premium 3 BHK</option>
                            <option value="villa">Row Houses / Villas</option>
                        </select>
                    </div>

                    <button type="submit" class="submit-btn">
                        <span>Get Expert Callback</span>
                        <div class="btn-shine"></div>
                    </button>
                    
                    <p class="form-footer">🛡️ Your data is 100% secure with us.</p>
                </form>
            </div>

        </div>
    </div>
</section>

<style>
:root {
    --primary: #0087cb;
    --secondary: #f37321;
    --white: #ffffff;
}

.cta-parallax-section {
    position: relative;
    padding: 65px 0;
    overflow: hidden;
    min-height: 600px;
    display: flex;
    align-items: center;
}

/* Parallax Effect */
.parallax-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 120%; /* Taller than container for movement */
    background-image: url('https://i.pinimg.com/1200x/dd/e7/11/dde711b69812bac9d0cbdd92d3cf2c22.jpg');
    background-size: cover;
    background-position: center;
    z-index: -2;
    transform: translateY(0);
    will-change: transform;
}

.overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0, 44, 84, 0.9) 0%, rgba(0, 0, 0, 0.6) 100%);
    z-index: -1;
}

.container { max-width: 1200px; margin: 0 auto; padding: 0 20px; position: relative; }

.cta-grid {
    display: grid;
    grid-template-columns: 1fr 450px;
    gap: 60px;
    align-items: center;
}

/* Left Content Styles */
.cta-content { color: var(--white); }
.badge { background: var(--secondary); padding: 5px 15px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; margin-bottom: 20px; display: inline-block; }
.cta-content h2 { font-size: 3.5rem; line-height: 1.2; margin-bottom: 20px; font-weight: 800; }
.cta-content h2 span { color: var(--secondary); }
.cta-content p { font-size: 1.2rem; opacity: 0.9; margin-bottom: 30px; max-width: 500px; }

.benefit-list { list-style: none; padding: 0; }
.benefit-list li { margin-bottom: 15px; font-size: 1.1rem; display: flex; align-items: center; }
.check-icon { background: var(--secondary); color: white; width: 24px; height: 24px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-right: 15px; font-size: 0.8rem; }

/* Form Card (Glassmorphism) */
.cta-form-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 30px;
    padding: 40px;
    box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    transition: 0.4s;
}

.cta-form-card:hover { transform: translateY(-5px); border-color: rgba(255, 255, 255, 0.4); }

.form-header { text-align: center; margin-bottom: 30px; }
.form-header h3 { color: var(--white); font-size: 1.8rem; margin-bottom: 5px; }
.form-header p { color: rgba(255,255,255,0.7); font-size: 0.9rem; }

/* Animated Input Groups */
.input-group { position: relative; margin-bottom: 25px; }
.input-group input, .input-group select {
    width: 100%;
    padding: 12px 0;
    background: transparent;
    border: none;
    border-bottom: 2px solid rgba(255,255,255,0.3);
    color: var(--white);
    font-size: 1rem;
    transition: 0.3s;
}

.input-group label {
    position: absolute;
    top: 12px;
    left: 0;
    color: rgba(255,255,255,0.5);
    pointer-events: none;
    transition: 0.3s;
}

/* Floating Label Animation */
.input-group input:focus ~ label,
.input-group input:not(:placeholder-shown) ~ label {
    top: -15px;
    font-size: 0.8rem;
    color: var(--secondary);
}

.input-group input:focus { border-bottom-color: var(--secondary); outline: none; }

/* Modern Select Styling */
.input-group select { cursor: pointer; color: rgba(255,255,255,0.8); }
.input-group select option { background: #333; }

/* Pulsing Submit Button */
.submit-btn {
    width: 100%;
    padding: 18px;
    border: none;
    border-radius: 12px;
    background: var(--secondary);
    color: white;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: 0.3s;
    box-shadow: 0 10px 20px rgba(243, 115, 21, 0.3);
}

.submit-btn:hover { background: #d65d14; transform: scale(1.02); }

.btn-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: 0.5s;
    animation: shine 3s infinite;
}

@keyframes shine {
    0% { left: -100%; }
    20% { left: 100%; }
    100% { left: 100%; }
}

.form-footer { color: rgba(255,255,255,0.5); font-size: 0.75rem; text-align: center; margin-top: 15px; }

/* Reveal Animation */
.reveal { opacity: 0; transform: translateY(30px); transition: 1s ease-out; }
.reveal.active { opacity: 1; transform: translateY(0); }

@media (max-width: 992px) {
    .cta-grid { grid-template-columns: 1fr; gap: 40px; }
    .cta-content h2 { font-size: 2.5rem; }
    .cta-form-card { max-width: 100%; }
}
</style>

<script>
// Parallax Background Logic
window.addEventListener('scroll', function() {
    const scrollPos = window.pageYOffset;
    const parallax = document.querySelector('.parallax-bg');
    const section = document.querySelector('.cta-parallax-section');
    
    // Calculate if section is in view
    const sectionTop = section.offsetTop;
    const sectionHeight = section.offsetHeight;
    
    if (scrollPos + window.innerHeight > sectionTop && scrollPos < sectionTop + sectionHeight) {
        // Move background at 40% of scroll speed
        const move = (scrollPos - sectionTop) * 0.4;
        parallax.style.transform = `translateY(${move}px)`;
    }
});

// Reveal Animation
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
<footer class="creative-footer">
    <div class="container">
        <div class="footer-grid">
            
            <div class="footer-col reveal">
                <div class="footer-logo">
                    <img src="img/daunify_logo.jpg" alt="Logo" class="logo-img1" width="200px" style="background-color: whitesmoke;padding: 10px;border-radius: 5px;">
                    <!-- <span class="logo-text">DAUNIFY<span>REALTY</span></span> -->
                </div>
                <p class="footer-about">
                    Redefining luxury real estate in Pune with transparent dealings and premium curated properties. Your dream space, our commitment.
                </p>
                <div class="social-links">
          <div class="social-links">
    <a href="#" class="social-icon fb" title="Facebook">
        <i class="bi bi-facebook"></i>
    </a>
    <a href="#" class="social-icon ig" title="Instagram">
        <i class="bi bi-instagram"></i>
    </a>
</div>
                </div>
            </div>

            <div class="footer-col reveal">
                <h4 class="col-title">Quick Navigation</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="projects.php">Our Projects</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-col reveal">
                <h4 class="col-title">Get In Touch</h4>
               <div class="contact-info">
    <div class="contact-item">
        <span class="icon-box1"><i class="bi bi-geo-alt-fill"></i></span>
        <p>SN- 256-1A-1103, Kalpataru Harmony. <br>Wakad Pune - MH 411057</p>
    </div>
    
    <div class="contact-item">
        <span class="icon-box1"><i class="bi bi-telephone-fill"></i></span>
        <p><a href="tel:+919175751267">+91 91757 51267</a></p>
    </div>
    
    <div class="contact-item">
        <span class="icon-box1"><i class="bi bi-envelope-at-fill"></i></span>
        <p><a href="mailto:info@daunifyrealty.com">info@daunifyrealty.com</a></p>
    </div>
</div>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Daunify Realty, All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
:root {
    --f-bg: #0a1118;
    --f-accent: #f37321;
    --f-blue: #0087cb;
    --f-text: #a0a0a0;
    --f-white: #ffffff;
}

.creative-footer {
    background: var(--f-bg);
    padding: 80px 0 30px;
    color: var(--f-white);
    font-family: 'Inter', sans-serif;
    position: relative;
    overflow: hidden;
}

.container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

.footer-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1.2fr;
    gap: 50px;
    margin-bottom: 50px;
}

/* Brand Section */
.footer-logo { display: flex; align-items: center; margin-bottom: 20px; }
.logo-text { font-size: 1.5rem; font-weight: 800; letter-spacing: 1px; }
.logo-text span { color: var(--f-accent); }
.footer-about { color: var(--f-text); line-height: 1.6; margin-bottom: 25px; font-size: 0.95rem; }

/* Social Icons Animation */
.social-links { display: flex; gap: 12px; }
.social-icon {
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.05);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    text-decoration: none;
    color: var(--f-white);
    font-weight: bold;
    transition: 0.4s;
    border: 1px solid rgba(255,255,255,0.1);
}
.social-icon:hover {
    background: var(--f-blue);
    transform: translateY(-5px) rotate(8deg);
    border-color: var(--f-blue);
    box-shadow: 0 10px 20px rgba(0, 135, 203, 0.3);
}

/* Column Titles */
.col-title {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 30px;
    position: relative;
    padding-bottom: 10px;
}
.col-title::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 40px;
    height: 3px;
    background: var(--f-accent);
    border-radius: 3px;
}

/* Quick Links Animation */
.footer-links { list-style: none; padding: 0; }
.footer-links li { margin-bottom: 12px; }
.footer-links a {
    color: var(--f-text);
    text-decoration: none;
    font-size: 0.95rem;
    transition: 0.3s;
    position: relative;
}
.footer-links a:hover { color: var(--f-white); padding-left: 8px; }
.footer-links a::before {
    content: '→';
    position: absolute;
    left: -20px;
    opacity: 0;
    transition: 0.3s;
    color: var(--f-accent);
}
.footer-links a:hover::before { opacity: 1; left: -15px; }

/* Contact Details */
.contact-item { display: flex; gap: 15px; margin-bottom: 20px; }
.contact-item .icon { font-size: 1.2rem; }
.contact-item p { margin: 0; color: var(--f-text); font-size: 0.95rem; line-height: 1.5; }
.contact-item a { color: var(--f-text); text-decoration: none; transition: 0.3s; }
.contact-item a:hover { color: var(--f-blue); }

/* Footer Bottom */
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.05);
    padding-top: 30px;
    text-align: center;
    color: #555;
    font-size: 0.85rem;
}

/* Scroll Animation Logic */
.reveal { opacity: 0; transform: translateY(20px); transition: 0.8s ease-out; }
.reveal.active { opacity: 1; transform: translateY(0); }

@media (max-width: 992px) {
    .footer-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
    .footer-grid { grid-template-columns: 1fr; }
}
.social-links {
    display: flex;
    gap: 15px;
}

.social-icon {
    width: 45px;
    height: 45px;
    background: rgba(255, 255, 255, 0.05);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    text-decoration: none;
    color: #ffffff;
    font-size: 1.4rem; /* BI icons look better slightly larger */
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Facebook Hover */
.social-icon.fb:hover {
    background: #1877F2;
    border-color: #1877F2;
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(24, 119, 242, 0.3);
}

/* Instagram Hover */
.social-icon.ig:hover {
    background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%);
    border-color: transparent;
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(214, 36, 159, 0.3);
}

.social-icon i {
    display: flex; /* Ensures the icon is perfectly centered */
    transition: transform 0.4s;
}

.social-icon:hover i {
    transform: scale(1.1);
}
</style>

<script>
// Simple Scroll Reveal Trigger
function revealFooter() {
    var reveals = document.querySelectorAll(".reveal");
    for (var i = 0; i < reveals.length; i++) {
        var windowHeight = window.innerHeight;
        var elementTop = reveals[i].getBoundingClientRect().top;
        if (elementTop < windowHeight - 50) {
            reveals[i].classList.add("active");
        }
    }
}
window.addEventListener("scroll", revealFooter);
window.addEventListener("load", revealFooter);
</script>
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