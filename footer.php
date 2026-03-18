<!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                     <a href="/" class="logo">
    <img src="https://hb-moving.com/wp-content/uploads/2026/03/cropped-logohm.png" 
         alt="HB Moving Logo"
         class="logo-img">  
    <!-- HB <span>Moving</span> -->
</a>
                    <p>Your trusted partner for professional moving services in the DMV area. Licensed, insured, and committed to making your move stress-free.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/hbmovingcompany/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <!-- <a href="https://www.instagram.com/hbmoving?igsh=MWRzdnlmNjlhMnMy" aria-label="Twitter"><i class="fab fa-twitter"></i></a> -->
                        <a href="https://www.instagram.com/hbmoving?igsh=MWRzdnlmNjlhMnMy" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/company/hb-moving-company/" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <!-- <a href="https://www.linkedin.com/company/hb-moving-company/" aria-label="Yelp"><i class="fab fa-yelp"></i></a> -->
                    </div>
                </div>
                <div class="footer-column">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#areas">Service Areas</a></li>
                        <li><a href="#reviews">Reviews</a></li>
                        <li><a href="#blog">Blog</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Our Services</h4>
                    <ul>
                        <li><a href="#services">Residential Moving</a></li>
                        <li><a href="#services">Commercial Moving</a></li>
                        <li><a href="#services">Packing Services</a></li>
                        <li><a href="#services">Long Distance</a></li>
                        <li><a href="#services">Storage Solutions</a></li>
                        <li><a href="#services">Furniture Assembly</a></li>
                    </ul>
                </div>
                <div class="footer-column footer-contact">
                    <h4>Contact Us</h4>
                    <p><i class="fas fa-phone"></i> (571)584-3799</p>
                    <p><i class="fas fa-envelope"></i> info@hb-moving.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Serving DMV Area</p>
                    <p><i class="fas fa-clock"></i> Mon-Sun: 8am-8pm</p>
                    <!-- <p><i class="fas fa-clock"></i> Sunday: 8AM - 6PM</p> -->
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 HB Moving Company. All rights reserved.</p>
                <!-- <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Refund Policy</a>
                </div> -->
                <div class="footer-links">
    <a href="#" onclick="openPolicy('privacy')">Privacy Policy</a>
    <a href="#" onclick="openPolicy('terms')">Terms of Service</a>
    <a href="#" onclick="openPolicy('refund')">Refund Policy</a>
</div>

            </div>
        </div>
       <div id="policyModal" class="policy-modal">
    <div class="policy-box">

        <!-- ✅ Close Button -->
        <span class="policy-close" onclick="closePolicy()">×</span>

        <div id="policyContent"></div>

    </div>
</div>
    </footer>
    <script>
function openPolicy(type){

    let content = "";

    if(type === "privacy"){
        content = `
        <h2>Privacy Policy</h2>
        <p><strong>Last Updated: 2026</strong></p>

<p>
At our company, we respect your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use, and safeguard information when you visit or use our website.
</p>

<h2>Information We Collect</h2>

<p>
We may collect personal information that you voluntarily provide when filling out contact forms, requesting a quote, or communicating with us. This may include:
</p>

<ul style="color: black">
<li>Full name</li>
<li>Phone number</li>
<li>Email address</li>
<li>Moving address details</li>
<li>Additional quote form information</li>
</ul>

<h2>Information Protection</h2>

<p>
We implement reasonable technical and organizational security measures to protect your data from unauthorized access or misuse. However, no internet system can guarantee absolute security.
</p>

<h2>Cookies</h2>

<p>
Our website may use cookies to improve performance and user experience.
</p>

<h2>Your Rights</h2>

<p>
You may request access, correction, or deletion of stored personal data by contacting us through website support.
</p>
        `;
    }

    if(type === "terms"){
        content = `
        <h2>Terms of Service</h2>
        <p><strong>Last Updated: 2026</strong></p>

<h2>Service Description</h2>

<p>
We provide professional moving, packing, loading, and transportation-related services. Service availability may vary depending on location and operational capacity.
</p>

<h2>User Responsibilities</h2>

<ul style="color: black">
<li>Provide accurate information</li>
<li>Prepare belongings unless packing service is requested</li>
<li>Follow safety instructions</li>
</ul>

<h2>Pricing and Payments</h2>

<p>
Prices are provided through quotes or agreements. Additional charges may apply for stairs, heavy objects, or special handling.
</p>

<h2>Liability Limitation</h2>

<p>
We are not responsible for pre-existing damage to items being moved. Customers must declare fragile items.
</p>
        `;
    }

    if(type === "refund"){
        content = `
        <h2>Refund Policy</h2>
       <p><strong>Last Updated: 2026</strong></p>

<h2>Service Refund Eligibility</h2>

<p>
Refunds may be considered if cancellation is made 24–48 hours before scheduled service or if service failure occurs due to company operational issues.
</p>

<h2>Non-Refundable Cases</h2>

<ul style="color: black">
<li>Completed services</li>
<li>Customer cancellation after service start</li>
<li>Incorrect customer information</li>
<li>External factors like weather or road restrictions</li>
</ul>

<h2>Processing Time</h2>

<p>
Refund processing may take 7–14 business days depending on payment method.
</p>
        `;
    }

    document.getElementById("policyContent").innerHTML = content;
    document.getElementById("policyModal").style.display = "block";
}

function closePolicy(){
    document.getElementById("policyModal").style.display = "none";
}
</script>

    