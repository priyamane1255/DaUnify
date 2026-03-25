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
<style>
  :root {
    --brand-orange: #f37321;
    --brand-blue: #0087cb;
    --dark-text: #1a1a1a;
    --glass-bg: rgba(255, 255, 255, 0.85);
}

.header-creative {
    padding-top: 20px;
    transition: all 0.4s ease;
}

/* Floating Pill Container */
.nav-container {
    max-width: 1200px;
}

.nav-glass-wrapper {
    background: var(--glass-bg);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 10px 30px;
    border-radius: 100px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

/* Logo Styling */
.logo-circle {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    overflow: hidden;
    display: inline-block;
    vertical-align: middle;
    border: 2px solid var(--brand-blue);
}

.brand-text {
    font-weight: 900;
    font-size: 1.4rem;
    color: var(--dark-text);
    margin-left: 10px;
    letter-spacing: -0.5px;
    text-transform: lowercase;
}

.brand-text span {
    text-transform: uppercase;
    color: var(--brand-blue);
}

.nav-link-custom{
  position: relative;
  color: #222 !important;
  font-weight: 600;
  padding: 10px 18px !important;
  transition: 0.3s;
}

/* LINE ANIMATION */
.nav-link-custom::before{
  content: "";
  position: absolute;
  left: 0;
  bottom: 0;
  width: 0%;
  height: 2px;
  background: linear-gradient(90deg,#f37321,#0087cb);
  transition: 0.4s;
}

/* GLOW EFFECT */
.nav-link-custom:hover{
  color: #f37321 !important;
  text-shadow: 0 0 8px rgba(243,115,33,0.4);
}

.nav-link-custom:hover::before{
  width: 100%;
}/* REMOVE DEFAULT BOOTSTRAP ARROW */
.blog-arrow::after{
  display: none !important;
}

/* CUSTOM ARROW */
.blog-arrow{
  display: flex;
  align-items: center;
  gap: 6px;
}

/* ADD ARROW ICON */
.blog-arrow::before{
  content: "➜";
  font-size: 14px;
  transition: 0.3s;
}

/* ROTATE ON HOVER */
.dropdown:hover .blog-arrow::before{
  transform: translateX(3px);
  color: #f37321;
}
/* Modern CTA Button */
.btn-modern-cta {
     background: #000;
    color: white;
    text-decoration: none;
    padding: 8px 8px 8px 20px;
    border-radius: 50px;
    display: flex;

    align-items: center;
    font-weight: 600;
    font-size: 0.9rem;
    transition: transform 0.3s ease, background 0.3s ease;
}

.btn-modern-cta .icon-circle {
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

.btn-modern-cta:hover {
   
    background:#0087cb;
    transform: translateY(-2px);
    color: white;
}

.btn-modern-cta:hover .icon-circle {
    transform: rotate(45deg);
}

/* Dropdown Animation */
.animate.slideIn {
    animation-duration: 0.3s;
    animation-fill-mode: both;
    animation-name: slideIn;
}

@keyframes slideIn {
    0% { transform: translateY(1rem); opacity: 0; }
    100% { transform: translateY(0rem); opacity: 1; }
}

/* Scrolling Effect */
.header-scrolled .nav-glass-wrapper {
    padding: 5px 25px;
    background: rgba(255, 255, 255, 0.98);
}
.logo-img{
  height:45px;
  transition:0.4s;
}

.logo-img:hover{
  transform:rotate(-5deg) scale(1.1);
}/* ===== DROPDOWN BASE ===== */
.dropdown-menu{
  display: block;
  opacity: 0;
  visibility: hidden;
  transform: translateY(15px) scale(0.95);
  transition: all 0.3s ease;
  border: none;
  border-radius: 12px;
  padding: 10px;
  min-width: 220px;

  /* Glass Effect */
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(10px);

  /* Shadow */
  box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

/* SHOW DROPDOWN */
.dropdown:hover .dropdown-menu{
  opacity: 1;
  visibility: visible;
  transform: translateY(0) scale(1);
}

/* ===== DROPDOWN ITEMS ===== */
.dropdown-item{
  position: relative;
  padding: 10px 15px;
  border-radius: 8px;
  font-weight: 500;
  color: #333;
  transition: 0.3s;
  overflow: hidden;
}


/* HOVER EFFECT */
.dropdown-item:hover{
  background: rgba(243,115,33,0.08);
  color: #f37321;
  transform: translateX(5px);
}

/* BORDER ANIMATION ON HOVER */
.dropdown-item:hover::before{
  height: 70%;
}
/* HIDE DESKTOP NAV IN MOBILE */
@media(max-width:768px){
  .navbar-collapse{
    display: none !important;
  }
}

/* CUSTOM TOGGLE */
.custom-toggle{
  font-size: 26px;
  background: none;
  border: none;
  cursor: pointer;
  margin-left: auto;
}
/* OVERLAY BACKGROUND (Poora screen cover karega) */
.mobile-menu {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh; /* Full Height */
    background: rgba(0, 0, 0, 0.6); /* Thoda dark overlay */
    z-index: 10000 !important; /* Header se hamesha upar rahega */
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s ease-in-out;
}

/* ACTIVE STATE */
.mobile-menu.active {
    opacity: 1;
    visibility: visible;
}

/* SIDEBAR BOX (White panel) */
.menu-box {
    position: absolute;
    right: -100%; /* Shuru me bahar rahega */
    top: 0;
    width: 85%; /* Mobile me thoda space chod kar */
    max-width: 400px;
    height: 100%;
    background: #fff;
    padding: 30px;
    transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    box-shadow: -10px 0 30px rgba(0,0,0,0.2);
    /* Border radius agar aapko corner round chaiye */
    border-radius: 30px 0 0 30px; 
}

/* Slide in when active */
.mobile-menu.active .menu-box {
    right: 0;
}

/* Header inside Sidebar */
.menu-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.menu-logo {
    height: 35px;
}

.close-btn {
    font-size: 32px;
    color: #333;
    cursor: pointer;
    line-height: 1;
}

/* Links Styling inside Sidebar */
.menu-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.menu-links li {
    margin-bottom: 15px;
}

.menu-links a, .menu-links .dropdown-toggle {
    text-decoration: none;
    color: #1a1a1a;
    font-size: 20px;
    font-weight: 600;
    display: block;
    padding: 10px 0;
    margin-top: 12px;
    width: 100%;
    border: none;
    background: none;
    text-align: left;
}

/* Submenu Fix */
.submenu {
    list-style: none;
    padding-left: 20px;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out;
}

.dropdown.active .submenu {
    max-height: 200px; /* Expandable height */
    margin-top: 5px;
}

.submenu li a {
    font-size: 16px;
    color: #666;
    font-weight: 400;
}

/* Button inside Sidebar */
.menu-btn {
    margin-top: auto; /* Push to bottom */
    background: #000;
    color: #fff !important;
    text-align: center;
    padding: 15px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.menu-btn:hover {
    background: var(--brand-blue);
}
@media(max-width:768px){

  .nav-glass-wrapper{
    padding: 10px 15px;
    border-radius: 50px;
  }

  .logo-img{
    height: 35px;
  }

  /* TOGGLER FIX */
  .navbar-toggler{
    outline: none;
    box-shadow: none;
  }

  /* MOBILE MENU */
  .navbar-collapse{
    background: white;
    margin-top: 15px;
    padding: 15px;
    border-radius: 15px;
  }

  .navbar-nav{
    gap: 10px;
  }

  .nav-link-custom{
    padding: 8px 10px !important;
    font-size: 14px;
  }

  /* CTA BUTTON FULL WIDTH */
  .nav-cta-wrapper{
    width: 100%;
    margin-top: 10px;
  }

  .btn-modern-cta{
    width: 100%;
    justify-content: space-between;
  }

}/* Header Layout Fix */
.nav-glass-wrapper {
    display: flex;
    justify-content: space-between; /* Logo left, Button right */
    align-items: center;
}

/* Hide desktop toggle by default, show only on mobile */
.custom-toggle {
    display: none; 
    font-size: 24px;
    background: none;
    border: none;
    cursor: pointer;
    color: var(--dark-text);
}

@media(max-width: 991px) {
    .navbar-collapse {
        display: none !important; /* Hide standard bootstrap nav */
    }
    .custom-toggle {
        display: block; /* Show hamburger only on mobile/tablet */
    }
    .nav-glass-wrapper {
        padding: 8px 20px;
    }
    .logo-img {
        height: 35px;
    }
}

/* Mobile Menu Side Drawer Improvements */
.menu-box {
    box-shadow: -10px 0 30px rgba(0,0,0,0.1);
    overflow-y: auto; /* Scroll if links are many */
}

.menu-links .dropdown-toggle {
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    width: 100%;
}

.submenu {
    list-style: none;
    padding-left: 20px;
    margin-bottom: 10px;
    border-left: 2px solid var(--brand-orange);
    display: none; /* Hidden by default */
}

/* Active class to show submenu in JS */
.mobile-menu .dropdown.active .submenu {
    display: block;
}
</style>
<!-- header -->
<header class="header-creative fixed-top">
    <nav class="navbar navbar-expand-lg">
        <div class="container nav-container">
            <div class="nav-glass-wrapper d-flex align-items-center w-100">
                
               <a class="navbar-brand" href="index.php">
          <img src="img/daunify_logo.jpg" class="logo-img">
        </a>

                <button class="custom-toggle" id="menuToggle">
  ☰
</button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav mx-auto align-items-center">
                        <li class="nav-item"><a class="nav-link nav-link-custom" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link nav-link-custom" href="about.php">About</a></li>
                        <li class="nav-item"><a class="nav-link nav-link-custom" href="services.php">Services</a></li>
                         <li class="nav-item"><a class="nav-link nav-link-custom" href="projects.php">Projects</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link nav-link-custom dropdown-toggle" href="#" id="blogNav" data-bs-toggle="dropdown">
                                Blogs
                            </a>
                            <ul class="dropdown-menu border-0 shadow-lg animate slideIn">
                                <li><a class="dropdown-item" href="#">Blog 1</a></li>
                                <li><a class="dropdown-item" href="#">Blog 2</a></li>
                            </ul>
                        </li>
                    </ul>
                    
                    <div class="nav-cta-wrapper">
                        <a href="contact.php" class="btn-modern-cta">
                            <span>Connect With us</span>
                            <div class="icon-circle"><i class="bi bi-arrow-up-right"></i></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
<div class="mobile-menu" id="mobileMenu">

  <div class="menu-box">
    
    <div class="menu-header">
      <img src="img/daunify_logo.jpg" class="menu-logo">
      <span class="close-btn" id="closeMenu">&times;</span>
    </div>

    <ul class="menu-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="projects.php">Projects</a></li>

      <li class="dropdown">
        <span class="dropdown-toggle">Blogs </span>
        <ul class="submenu">
          <li><a href="#">Blog 1</a></li>
          <li><a href="#">Blog 2</a></li>
        </ul>
      </li>
    </ul>

    <div class="nav-cta-wrapper">
                        <a href="contact.php" class="btn-modern-cta">
                            <span>Connect With us</span>
                            <div class="icon-circle"><i class="bi bi-arrow-up-right"></i></div>
                        </a>
                    </div>
  </div>

</div>
<script>
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenu = document.getElementById('closeMenu');
    const dropdownToggles = document.querySelectorAll('.mobile-menu .dropdown-toggle');

    // Open Menu
    menuToggle.addEventListener('click', () => {
        mobileMenu.classList.add('active');
    });

    // Close Menu
    closeMenu.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
    });

    // Close Menu when clicking outside the box
    mobileMenu.addEventListener('click', (e) => {
        if (e.target === mobileMenu) mobileMenu.classList.remove('active');
    });

    // Mobile Dropdown Toggle
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
            const parent = toggle.parentElement;
            parent.classList.toggle('active');
        });
    });
</script>