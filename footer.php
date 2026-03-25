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
        <span class="icon-box"><i class="bi bi-geo-alt-fill"></i></span>
        <p>SN- 256-1A-1103, Kalpataru Harmony. <br>Wakad Pune - MH 411057</p>
    </div>
    
    <div class="contact-item">
        <span class="icon-box"><i class="bi bi-telephone-fill"></i></span>
        <p><a href="tel:+919175751267">+91 91757 51267</a></p>
    </div>
    
    <div class="contact-item">
        <span class="icon-box"><i class="bi bi-envelope-at-fill"></i></span>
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