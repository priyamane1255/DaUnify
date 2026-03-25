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
<?php
// Database Connection (Agar pehle se upar include nahi kiya hai)
include 'header.php'?>
<section class="parallax-expertise">
    <div class="parallax-bg"></div> <div class="parallax-overlay"></div>
    
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-8 text-center parallax-content">
                <span class="badge-expertise">Contact</span>
                <h2 class="display-5 fw-bold text-white mt-3">Find Your Next Move</h2>
                <p class="lead text-white-50">
                 From consultation to keys—we’re with you at every step.
                </p>
              
            </div>
        </div>
    </div>
</section>
<section class="daunify-contact-section">
    <div class="area">
        <ul class="circles">
            <li></li><li></li><li></li><li></li><li></li>
            <li></li><li></li><li></li><li></li><li></li>
        </ul>
    </div>

    <div class="contact-container reveal">
        <div class="contact-info">
            <h1 class="faint-logo-text">DAUNIFY</h1>
            <div class="info-header">
                <h2>Let’s Start <br>Your Journey.</h2>
                <p>Connect with Pune’s trusted real estate advisors. Your dream space is one conversation away.</p>
            </div>

            <div class="contact-details">
                <div class="details-item">
                    <div class="icon-box"><i class="bi bi-geo-alt-fill"></i></div>
                    <p>SN- 256-1A-1103, Kalpataru Harmony.
Wakad Pune - MH 411057</p>
                </div>
                <div class="details-item">
                    <div class="icon-box"><i class="bi bi-envelope-at-fill"></i></div>
                    <p>info@daunifyrealty.com</p>
                </div>
                <div class="details-item">
                    <div class="icon-box"><i class="bi bi-telephone-outbound-fill"></i></div>
                    <p>+91 91757 51267</p>
                </div>
            </div>
        </div>

        <div class="contact-form-wrapper">
            <form class="glass-form">
                <h3>Drop Us a Message</h3>
                
                <div class="input-group-modern">
                    <input type="text" id="name" required placeholder=" ">
                    <label for="name">Your Full Name</label>
                    <i class="bi bi-person-circle"></i>
                </div>

                <div class="input-group-modern">
                    <input type="email" id="email" required placeholder=" ">
                    <label for="email">Email Address</label>
                    <i class="bi bi-envelope-check"></i>
                </div>

                <div class="input-group-modern">
                    <input type="tel" id="phone" required placeholder=" ">
                    <label for="phone">Phone Number</label>
                    <i class="bi bi-phone"></i>
                </div>

                <div class="input-group-modern textarea-group">
                    <textarea id="message" rows="4" required placeholder=" "></textarea>
                    <label for="message">Your Vision or Project Interest...</label>
                    <i class="bi bi-chat-left-dots-fill"></i>
                </div>

                <button type="submit" class="submit-btn-animated">
                    <span>Send Message</span>
                    <i class="bi bi-rocket-takeoff-fill"></i>
                </button>
            </form>
        </div>
    </div>
</section>
<style>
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
    /* Color Palette */
:root {
    --logo-orange: #f37321;
    --logo-blue: #0087cb;
    --logo-dark: #222222;
    --logo-red: #a31e22;
    --bg-light: #f4f7f6;
}

.daunify-contact-section {
    position: relative;
    width: 100%;
    min-height: 100vh;
    background: #ffffff;
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 60px 20px;
    overflow: hidden; /* Important for background particles */
}

/* 1. BACKGROUND FLOATING ANIMATION (Cubes) */
.area{
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: 1;
}

.circles{
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    overflow: hidden;
    margin: 0; padding: 0;
}

.circles li{
    position: absolute;
    display: block;
    list-style: none;
    width: 20px; height: 20px;
    background: rgba(0, 135, 203, 0.08); /* Logo Blue, very faint */
    animation: animateCubes 25s linear infinite;
    bottom: -150px;
}

.circles li:nth-child(1){ left: 25%; width: 80px; height: 80px; animation-delay: 0s; }
.circles li:nth-child(2){ left: 10%; width: 20px; height: 20px; animation-delay: 2s; animation-duration: 12s; }
.circles li:nth-child(3){ left: 70%; width: 20px; height: 20px; animation-delay: 4s; }
.circles li:nth-child(4){ left: 40%; width: 60px; height: 60px; animation-delay: 0s; animation-duration: 18s; }
.circles li:nth-child(5){ left: 65%; width: 20px; height: 20px; animation-delay: 0s; }
.circles li:nth-child(6){ left: 75%; width: 110px; height: 110px; animation-delay: 3s; }
.circles li:nth-child(7){ left: 35%; width: 150px; height: 150px; animation-delay: 7s; }

@keyframes animateCubes {
    0%{ transform: translateY(0) rotate(0deg); opacity: 1; border-radius: 0; }
    100%{ transform: translateY(-1000px) rotate(720deg); opacity: 0; border-radius: 50%; }
}

/* 2. THE MAIN CONTAINER */
.contact-container {
    position: relative;
    z-index: 2;
    max-width: 1200px;
    width: 100%;
    display: flex;
    gap: 40px;
    transition: opacity 1s ease, transform 1s ease;
}

/* Page Load Animation (fade in) */
.contact-container.active {
    opacity: 1;
    transform: translateY(0);
}

/* LEFT SIDE (Info) */
.contact-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
}

.faint-logo-text {
    position: absolute;
    top: -40px; left: -20px;
    font-size: 8rem;
    font-weight: 900;
    color: rgba(0, 0, 0, 0.02); /* Almost invisible background logo */
    letter-spacing: 15px;
    z-index: -1;
}

.info-header h2 { font-size: 3rem; font-weight: 800; color: var(--logo-dark); margin-bottom: 15px; }
.info-header p { color: #777; font-size: 1.1rem; line-height: 1.7; margin-bottom: 40px; }

.contact-details { display: flex; flex-direction: column; gap: 20px; }
.details-item { display: flex; align-items: center; gap: 15px; }
.icon-box {
    width: 45px; height: 45px;
    background: rgba(0, 135, 203, 0.1);
    color: var(--logo-blue);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
}
.details-item p { color: #444; margin: 0; font-weight: 500; }

/* RIGHT SIDE (Form Wrapper) */
.contact-form-wrapper { flex: 1.2; display: flex; align-items: center; justify-content: center; }

/* 3. GLASS FORM EFFECT */
.glass-form {
    width: 100%;
    background: rgba(255, 255, 255, 0.7);
    padding: 50px;
    border-radius: 30px;
    backdrop-filter: blur(10px);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.4);
    transition: transform 0.3s ease;
}

/* Dynamic Shadow on hover */
.glass-form:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 70px rgba(0, 135, 203, 0.12);
}

.glass-form h3 { font-size: 1.6rem; font-weight: 700; color: var(--logo-dark); margin-bottom: 30px; text-align: center;}

/* 4. MODERN INPUT FIELD ANIMATION */
.input-group-modern {
    position: relative;
    margin-bottom: 25px;
}

.input-group-modern input, 
.input-group-modern textarea {
    width: 100%;
    padding: 15px 15px 15px 45px; /* Leave space for icon */
    background: #fff;
    border: 2px solid #eee;
    border-radius: 12px;
    outline: none;
    font-size: 1rem;
    color: #444;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.input-group-modern i {
    position: absolute;
    left: 15px; top: 18px;
    font-size: 1.2rem;
    color: #aaa;
    transition: color 0.3s ease;
}

.input-group-modern label {
    position: absolute;
    left: 45px; top: 18px;
    color: #999;
    font-size: 1rem;
    pointer-events: none;
    transition: all 0.3s ease;
}

/* Input Focus Effects */
.input-group-modern input:focus,
.input-group-modern textarea:focus {
    border-color: var(--logo-blue);
    box-shadow: 0 5px 15px rgba(0, 135, 203, 0.1);
}

.input-group-modern input:focus + label,
.input-group-modern textarea:focus + label,
.input-group-modern input:not(:placeholder-shown) + label,
.input-group-modern textarea:not(:placeholder-shown) + label {
    top: -12px;
    left: 15px;
    font-size: 0.8rem;
    background: #fff;
    padding: 0 5px;
    color: var(--logo-blue);
    font-weight: 600;
}

.input-group-modern input:focus ~ i,
.input-group-modern textarea:focus ~ i {
    color: var(--logo-blue);
}

/* Fix for textarea icon alignment */
.textarea-group i { top: 18px; }

/* 5. SUBMIT BUTTON ANIMATION */
.submit-btn-animated {
    width: 100%;
    padding: 15px;
    background: var(--logo-orange);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    overflow: hidden;
    position: relative;
    display: flex; align-items: center; justify-content: center; gap: 10px;
    transition: background 0.3s ease;
}

/* Rocket launch on hover */
.submit-btn-animated:hover i {
    animation: launchRocket 0.8s ease forwards;
}

@keyframes launchRocket {
    0% { transform: translateY(0); }
    30% { transform: translateY(-3px); }
    100% { transform: translateY(-50px) translateX(50px); opacity: 0; }
}

/* RESPONSIVE */
@media (max-width: 992px) {
    .contact-container { flex-direction: column; gap: 60px;}
    .faint-logo-text { font-size: 5rem; left: 0; }
    .info-header h2 { font-size: 2.2rem; }
}
@media (max-width: 768px) {
    .glass-form { padding: 30px; }
}
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
    // Reveal the main container shortly after page load
    const revealTarget = document.querySelector('.contact-container.reveal');
    setTimeout(() => {
        revealTarget.classList.add('active');
    }, 200); // 200ms delay for visual breath
});
        </script>
        <?php
// Database Connection (Agar pehle se upar include nahi kiya hai)
include 'footer.php'?>