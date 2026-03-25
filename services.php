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
                <span class="badge-expertise">Expertise</span>
                <h2 class="display-5 fw-bold text-white mt-3">Our Premium Services</h2>
                <p class="lead text-white-50">
                    Comprehensive real estate solutions tailored for the Pune market.
                </p>
              
            </div>
        </div>
    </div>
</section>

<section class="daunify-services-section">
    <div class="container">
      

        <div class="services-grid">
            <div class="service-pulsar reveal" style="--accent: var(--logo-blue);">
                <div class="service-content">
                    <div class="service-icon">
                        <i class="bi bi-house-heart"></i>
                    </div>
                    <div class="service-text">
                        <h3>Property Buying Assistance</h3>
                        <p>Finding the right property isn’t just about location—it’s about your future. We simplify the journey from site visits to final negotiations.</p>
                        <ul class="service-list">
                            <li><i class="bi bi-check2-circle"></i> Verified Listings</li>
                            <li><i class="bi bi-check2-circle"></i> Personalized Recommendations</li>
                            <li><i class="bi bi-check2-circle"></i> End-to-end Search Support</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="service-pulsar reveal" style="--accent: var(--logo-red);">
                <div class="service-content">
                    <div class="service-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="service-text">
                        <h3>Investment Advisory</h3>
                        <p>Maximize returns while minimizing risks. We provide strategic guidance backed by market trends and ROI analysis.</p>
                        <ul class="service-list">
                            <li><i class="bi bi-check2-circle"></i> High-Growth Insights</li>
                            <li><i class="bi bi-check2-circle"></i> Detailed ROI Analysis</li>
                            <li><i class="bi bi-check2-circle"></i> Portfolio Diversification</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="service-pulsar reveal" style="--accent: var(--logo-orange);">
                <div class="service-content">
                    <div class="service-icon">
                        <i class="bi bi-bank"></i>
                    </div>
                    <div class="service-text">
                        <h3>Home Loan Assistance</h3>
                        <p>Securing the right loan is as vital as the property. We connect you with leading banks for competitive rates and quick approvals.</p>
                        <ul class="service-list">
                            <li><i class="bi bi-check2-circle"></i> Eligibility Checks</li>
                            <li><i class="bi bi-check2-circle"></i> Competitive Interest Rates</li>
                            <li><i class="bi bi-check2-circle"></i> Stress-free Processing</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="service-pulsar reveal" style="--accent: var(--logo-dark);">
                <div class="service-content">
                    <div class="service-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div class="service-text">
                        <h3>Legal & Documentation</h3>
                        <p>In real estate, paperwork is peace of mind. Our experts handle title verification, RERA compliance, and agreement drafting.</p>
                        <ul class="service-list">
                            <li><i class="bi bi-check2-circle"></i> Title Verification</li>
                            <li><i class="bi bi-check2-circle"></i> RERA Compliance Check</li>
                            <li><i class="bi bi-check2-circle"></i> Registration Support</li>
                        </ul>
                    </div>
                </div>
            </div>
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
  :root {
    --logo-orange: #f37321;
    --logo-blue: #0087cb;
    --logo-dark: #222222;
    --logo-red: #a31e22;
}
body{
     background: rgba(245, 240, 240, 0.98);
}
.daunify-services-section {
    padding: 100px 0;
   
    overflow: hidden;
}

/* Service Grid Layout */
.services-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 40px;
   
}

.service-pulsar {
    background: #fff;
    border-radius: 25px;
    padding: 40px;
    position: relative;
    border: 1px solid #f0f0f0;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 10px 30px rgba(0,0,0,0.03);
}

/* The Hover Pulse Effect */
.service-pulsar:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
    border-color: var(--accent);
}

/* Icon Container */
.service-icon {
    width: 70px;
    height: 70px;
    background: #fff;
    border: 2px solid var(--accent);
    color: var(--accent);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    margin-bottom: 25px;
    transition: all 0.3s ease;
    box-shadow: 4px 4px 0px var(--accent);
}

.service-pulsar:hover .service-icon {
    background: var(--accent);
    color: #fff;
    box-shadow: 0px 0px 15px var(--accent);
    transform: rotate(-10deg);
}

.service-text h3 {
    font-size: 1.6rem;
    font-weight: 800;
    color: var(--logo-dark);
    margin-bottom: 15px;
}

.service-text p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 25px;
}

/* Service Points */
.service-list {
    list-style: none;
    padding: 0;
}

.service-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    color: #444;
}

.service-list li i {
    color: var(--accent);
    font-size: 1.1rem;
}

/* Mobile Responsiveness */
@media (max-width: 991px) {
    .services-grid {
        grid-template-columns: 1fr;
    }
    .service-pulsar {
        padding: 30px;
    }
}
    </style>
    <script>
   document.addEventListener("DOMContentLoaded", () => {
    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                // Add a staggered delay based on the card's index
                setTimeout(() => {
                    entry.target.classList.add('active');
                }, index * 150); 
            }
        });
    }, observerOptions);

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
});
        </script>
        <?php
// Database Connection (Agar pehle se upar include nahi kiya hai)
include 'footer.php'?>