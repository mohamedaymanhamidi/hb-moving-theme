<!DOCTYPE html>
<html lang="en">
    
<?php get_header(); ?>

<body>  
    
      

    <!-- Navigation -->
    <nav class="navbar" id="navbar" style="padding-bottom: 0px;padding-top: 0px;">
        <div class="zxq-licbar-91x" style="background:  #0A2A4A;width: 100%;color:white; font-size: 10px;font-weight: 500;text-align: center;padding: 8px 0;line-height: 1.2;}">
     USDOT License: 4507100 | MC: <span class="zxq-num-fix">01783823</span> | Fully Licensed & Insured
    </div>
        <div class="nav-container">
            <a href="/" class="logo">
                <img src="https://hb-moving.com/wp-content/uploads/2026/03/cropped-logohm.png" 
                    alt="HB Moving Logo"
                    class="logo-img">
            </a>
    
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#steps">Steps</a></li>
                <li><a href="#reviews">Reviews</a></li>
                <li><a href="#blog">Blog</a></li>
                <li><a href="#quote" class="nav-cta">Get Quote</a></li>
            </ul>
            
                <a class="top-button" href="tel:(571)584-3799">
						 Call Us-(571).584.3799
                </a>   
            <div class="mobile-menu">
                <i class="fas fa-bars"><style>navicon:before {background-color: black}</style></i>
            </div>
            
        </div>
    </nav>
   

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content" style=" margin-left: unset; margin-right: 0px; padding-left: 15px;">
            <div class="hero-slogan">Move Smart. Move Elite.</div>
                <h1>Professional & Reliable <span>Moving Company</span> in the DMV Area</h1>
                <p class="hero-subtitle">Stress-free moving solutions for homes and businesses. Licensed, insured, and trusted by hundreds of customers across Washington DC, Maryland, and Virginia.</p>
        </div>
                <div class="form-grid">
    <div class="hbm-quote-container">
        <div class="hbm-secure-badge">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
            </svg>
            Secure Form
        </div>
    
        <div class="hbm-quote-header">
            <h2>Request Your Free Moving Quote</h2>
            <p>All Fields Are Required</p>
        </div>

        <div class="hbm-step-indicator">
            <div class="hbm-step-line">
                <div class="hbm-step-line-progress" id="hbmProgressBar"></div>
            </div>
            <div class="hbm-step-circle hbm-active" data-step="1">1</div>
            <div class="hbm-step-circle" data-step="2">2</div>
            <div class="hbm-step-circle" data-step="3">3</div>
        </div>

        <div class="hbm-step-title" id="hbmStepTitle">Step 1 of 3</div>
         <form id="hbmQuoteForm" method="POST">
            <!-- Step 1: Contact -->
            <div class="hbm-form-step hbm-active" data-step="1">
                <div class="hbm-form-group">
                    <label for="hbmFullName">Full Name *</label>
                    <input type="text" id="hbmFullName" name="fullName" placeholder="John Doe" required aria-required="true">
                    <span class="hbm-error-message">Please enter your full name</span>
                </div>
                <div class="hbm-form-group">
                    <label for="hbmPhone">Phone Number *</label>
                    <input type="tel" id="hbmPhone" name="phone" placeholder="+15551234567" required aria-required="true">
                    <span class="hbm-error-message">Please enter a valid phone number</span>
                </div>
                <div class="hbm-form-group">
                    <label for="hbmEmail">Email Address *</label>
                    <input type="email" id="hbmEmail" name="email" placeholder="john@example.com" required aria-required="true">
                    <span class="hbm-error-message">Please enter a valid email address</span>
                </div>
                <div class="hbm-button-group">
                    <a href="tel:+18887982852" class="hbm-btn hbm-btn-navy">Call Now</a>
                    <button type="button" class="hbm-btn hbm-btn-primary" onclick="hbmNextStep(1)">Next Step</button>
                </div>
            </div>

            <!-- Step 2: Move Details -->
            <div class="hbm-form-step" data-step="2">
                <div class="hbm-form-group">
                    <label for="hbmMovingFrom">Moving From Address *</label>
                    <input type="text" id="hbmMovingFrom" name="movingFrom" placeholder="123 Current St, City, State" required aria-required="true">
                    <span class="hbm-error-message">Please enter your current address</span>
                </div>
                <div class="hbm-form-group">
                    <label for="hbmMovingTo">Moving To Address *</label>
                    <input type="text" id="hbmMovingTo" name="movingTo" placeholder="456 New St, City, State" required aria-required="true">
                    <span class="hbm-error-message">Please enter your destination address</span>
                </div>
                <div class="hbm-form-group">
                    <label for="hbmMoveType">Select Move Type *</label>
                    <select id="hbmMoveType" name="moveType" required aria-required="true">
                        <option value="">Choose move type...</option>
                        <option value="local-moving">Local Moving</option>
                        <option value="long-distance">Long Distance</option>
                        <option value="office-moving">Office Moving</option>
                        <option value="corporate-relocation">Corporate Relocation</option>
                        <option value="packing-services">Packing Services</option>
                    </select>
                    <span class="hbm-error-message">Please select a move type</span>
                </div>
                <div class="hbm-form-group">
                    <label for="hbmMoveSize">Select Estimated Size *</label>
                    <select id="hbmMoveSize" name="moveSize" required aria-required="true">
                        <option value="">Choose size...</option>
                        <option value="studio">Studio</option>
                        <option value="1-bedroom">1 Bedroom</option>
                        <option value="2-bedrooms">2 Bedrooms</option>
                        <option value="3-bedrooms">3 Bedrooms</option>
                        <option value="4-bedrooms">4+ Bedrooms</option>
                        <option value="office-commercial">Office/Commercial</option>
                    </select>
                    <span class="hbm-error-message">Please select a size</span>
                </div>
                <div class="hbm-form-group">
                    <label for="hbmMoveDate">Move Date *</label>
                    <input type="date" id="hbmMoveDate" name="moveDate" required aria-required="true" style="appearence:non;-webkit-appearance:none">
                    <span class="hbm-error-message">Please select a move date</span>
                </div>
                <div class="hbm-form-group">
                    <label for="hbmMoveHour">Move Hour *</label>
                    <select id="hbmMoveHour" name="moveHour" required aria-required="true">

                    <option value="">Select hour</option>

                    <!-- <option value="00">12 AM</option>
                    <option value="01">1 AM</option>
                    <option value="02">2 AM</option>
                    <option value="03">3 AM</option>
                    <option value="04">4 AM</option>
                    <option value="05">5 AM</option>
                    <option value="06">6 AM</option>
                    <option value="07">7 AM</option> -->
                    <option value="08">8 AM</option>
                    <option value="09">9 AM</option>
                    <option value="10">10 AM</option>
                    <option value="11">11 AM</option>

                    <option value="12">12 PM</option>
                    <option value="13">1 PM</option>
                    <option value="14">2 PM</option>
                    <option value="15">3 PM</option>
                    <option value="16">4 PM</option>
                    <option value="17">5 PM</option>
                    <!-- <option value="18">6 PM</option>
                    <option value="19">7 PM</option>
                    <option value="20">8 PM</option>
                    <option value="21">9 PM</option>
                    <option value="22">10 PM</option>
                    <option value="23">11 PM</option> -->

                    </select>
                </div>
                <div class="hbm-button-group">
                    <button type="button" class="hbm-btn hbm-btn-secondary" onclick="hbmPrevStep(2)">Back</button>
                    <button type="button" class="hbm-btn hbm-btn-primary" onclick="hbmNextStep(2)">Next Step</button>
                </div>
            </div>

            <!-- Step 3: Notes + Submit -->
            <div class="hbm-form-step" data-step="3">
                <div class="hbm-form-group">
                    <label for="hbmDetails">Additional Details</label>
                    <textarea id="hbmDetails" name="details" placeholder="Tell us about any special requirements, items needing extra care, parking restrictions, etc. (Optional)"></textarea>
                </div>
                <div class="hbm-button-group">
                    <button type="button" class="hbm-btn hbm-btn-secondary" onclick="hbmPrevStep(3)">Back</button>
                    <button type="submit" class="hbm-btn hbm-btn-primary">Get Free Estimate</button>
                </div>
                
                <p class="hbm-submit-note">By submitting, you agree to be contacted about your quote.</p>
            </div>
        </form>
        

        <div class="hbm-success-message" id="hbmSuccessMessage">
            <div class="hbm-success-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                </svg>
            </div>
            <h3>Thank You!</h3>
            <p>Your quote request has been submitted. Our team will contact you within 24 hours.</p>
        </div>
    </div>
    </div>
</section>
<section class="hero1" style="background: #ffffff; padding-top: 10px; padding-bottom: 10px;"> 

    <div class="hero-content1" style="background: #ffffff; min-height: 30vh; align-items: center; position: relative; overflow: hidden; padding-top: 0px; padding-bottom: 0px; max-width: 800px; margin: 0 auto; padding: 1.5rem 1rem 2rem; position: relative; z-index: 1; animation: fadeInUp 1s ease-out;">
        <div class="hero-stats" style="margin-top: 10px; padding-top: 10px;">
            <div class="stat-item">
                <div class="stat-number">500+</div>
                <div class="stat-label">Moves Completed</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Satisfaction Rate</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3+</div>
                <div class="stat-label">Years Experience</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Support Available</div>
            </div>
        </div>
    </div>
</section>   




    













    <!-- Quote Form Section -->
    <section class="quote-section" id="quote">
        <div class="container">
            <div class="quote-container">
                <div class="quote-info fade-in">
                    <h2>Get Your Free Moving Quote</h2>
                    <p>Ready to experience a stress-free move? Fill out the form and our team will provide you with a detailed, transparent quote within 24 hours.</p>
                    <ul class="quote-benefits">
                        <li><i class="fas fa-check"></i> Free, no-obligation estimates</li>
                        <li><i class="fas fa-check"></i> Competitive pricing guaranteed</li>
                        <li><i class="fas fa-check"></i> Flexible scheduling options</li>
                        <li><i class="fas fa-check"></i> Dedicated move coordinator</li>
                        <li><i class="fas fa-check"></i> Licensed and insured service</li>
                    </ul>
                    <a href="#home" class="btn-primary">
                    <i class="fas fa-calculator"></i>
                    Get Free Quote
                </a>   
                </div>
                
            </div>
        </div>
    </section>




    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-image fade-in">
                    <img src="https://hb-moving.com/wp-content/uploads/2026/03/img2.jpg" alt="Professional HB Moving Company team">
                </div>
                <div class="about-content fade-in">
                    <span class="section-label">About Us</span>
                    <h2 style="color: #0A2A4A;">Your Trusted Partner for Stress-Free Moving</h2>
                    <p>HB Moving Company is a locally operated, licensed, and insured moving company serving the entire DMV area. We specialize in providing seamless relocation experiences for both residential and commercial clients. Our team of professional trained movers is committed to handling your belongings with the utmost care and respect. With affordable pricing, transparent quotes, and a dedication to customer satisfaction guaranteed, we've built our reputation as the most reliable and punctual moving service in Washington DC, Maryland, and Virginia. Whether you're moving across the street or across the state, we ensure your transition is smooth, secure, and stress-free.</p>
                    <div class="about-features">
                        <div class="about-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Locally Operated in DMV</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-shield-alt"></i>
                            <span>Licensed & Insured</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-users"></i>
                            <span>Professional Trained Movers</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-dollar-sign"></i>
                            <span>Affordable Pricing</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-smile"></i>
                            <span>Customer Satisfaction Guaranteed</span>
                        </div>
                        <div class="about-feature">
                            <i class="fas fa-clock"></i>
                            <span>Reliable & Punctual</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-header fade-in">
                <span class="section-label">Our Services</span>
                <h2 style="color: #0A2A4A;">Comprehensive Moving Solutions</h2>
                <p>From residential moves to commercial relocations, we offer a full range of professional moving services tailored to your needs.</p>
            </div>
            <div class="services-grid">
                <div class="service-card fade-in">
                    <div class="service-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 style="color: #0A2A4A;">Corporate Relocation</h3>
                    <p>Seamless business transitions with minimal downtime. Our corporate relocation services ensure your office move is executed efficiently, allowing your business to resume operations quickly in your new location.</p>
                </div>
                <div class="service-card fade-in">
                    <div class="service-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3 style="color: #0A2A4A;">Packing Services</h3>
                    <p>Professional packing and unpacking services using high-quality materials. Our trained team carefully wraps, boxes, and protects your valuables, ensuring everything arrives at your new home in perfect condition.</p>
                </div>
                <div class="service-card fade-in">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 style="color: #0A2A4A;"> Local Moving</h3>
                    <p>Expert local moving services throughout the DMV area. Whether you're moving to a new apartment in Alexandria or a house in Fairfax, we provide efficient, same-day local moving solutions.</p>
                </div>
                <div class="service-card fade-in">
                    <div class="service-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3 style="color: #0A2A4A;">Office Moving</h3>
                    <p>Specialized office moving services for businesses of all sizes. We handle everything from desk disassembly to IT equipment transport, ensuring a smooth transition to your new workspace.</p>
                </div>
                <div class="service-card fade-in">
                    <div class="service-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <h3 style="color: #0A2A4A;">Long Distance Moving</h3>
                    <p>Reliable long-distance moving services beyond the DMV area. We provide detailed planning, secure transportation, and real-time tracking for interstate moves with guaranteed delivery timeframes.</p>
                </div>
                <div class="service-card fade-in">
                    <div class="service-icon">
                        <i class="fas fa-dolly"></i>
                    </div>
                    <h3 style="color: #0A2A4A;">Loading & Unloading</h3>
                    <p>Professional loading and unloading services for rental trucks or storage units. Our experienced movers maximize space utilization while ensuring your items are secured properly for transport.</p>
                </div>
                <div class="service-card fade-in">
                    <div class="service-icon">
                        <i class="fas fa-couch"></i>
                    </div>
                    <h3 style="color: #0A2A4A;">Furniture Assembly</h3>
                    <p>Expert furniture disassembly and reassembly services. We carefully take apart your large furniture pieces for safe transport and professionally reassemble them in your new home or office.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-us" id="why-choose" >
        <div class="container">
            <div class="section-header fade-in">
                <span class="section-label">Why Choose Us</span>
                <h2 style="color: #D4AF37;">The HB Moving Difference</h2>
                <p>Experience the premium moving service that sets us apart from other DMV moving companies.</p>
            </div>
            <div class="why-us-grid">
                <div class="why-us-item fade-in">
                    <div class="why-us-icon">
                        <i class="fas fa-certificate"></i>  
                    </div>
                    <h3 style="color:#D4AF37;">Licensed & Insured</h3>
                    <p>Full licensing and comprehensive insurance coverage for your complete peace of mind.</p>
                </div>
                <div class="why-us-item fade-in">
                    <div class="why-us-icon">   
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                    <h3 style="color:#D4AF37;">No Hidden Fees</h3>
                    <p>Transparent pricing with no surprise charges. What we quote is what you pay.</p>
                </div>
                <div class="why-us-item fade-in">
                    <div class="why-us-icon">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h3 style="color:#D4AF37;">Transparent Pricing</h3>
                    <p>Detailed, upfront quotes with clear breakdowns of all costs involved in your move.</p>
                </div>
                <div class="why-us-item fade-in">
                    <div class="why-us-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 style="color:#D4AF37;">5-Star Rated</h3>
                    <p>Consistently rated 5 stars by our customers for exceptional service quality.</p>
                </div>
                <div class="why-us-item fade-in">
                    <div class="why-us-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3 style="color: #D4AF37;">Professional Equipment</h3>
                    <p>State-of-the-art moving equipment and modern trucks to ensure safe transport.</p>
                </div>
                <div class="why-us-item fade-in">
                    <div class="why-us-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 style="color: #D4AF37;">Same-Day Moves Available</h3>
                    <p>Flexible scheduling with same-day moving services for urgent relocations.</p>
                </div>
                <div class="why-us-item fade-in">
                    <div class="why-us-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 style="color: #D4AF37;">Fast & Secure Transportation</h3>
                    <p>Efficient routing and careful handling to deliver your belongings safely and on time.</p>
                </div>
            </div>
        </div>
    </section>

    
    






<section class="how-it-works" aria-labelledby="how-it-works-title" id="steps">
        <div class="section-header">
            <span class="badge" style="color: #D4AF37;">Easy Steps</span>
            <h2 id="how-it-works-title" class="section-title" style="color: #0A2A4A;">How it Works</h2>
            <p class="section-subtitle">Moving made simple with our streamlined three-step process</p>
        </div>

        <div class="timeline" role="list">
            <!-- Step 1 -->
            <article class="step" role="listitem">
                <div class="step-circle" aria-hidden="true">
                    <span class="step-number">1</span>
                </div>
                <div class="step-content">
                    <h3 class="step-title">Contact Us</h3>
                    <p class="step-text">Simply fill out the form or give us a call and someone will get back to you with a free moving estimate.</p>
                </div>
            </article>

            <!-- Step 2 -->
            <article class="step" role="listitem">
                <div class="step-circle" aria-hidden="true">
                    <span class="step-number">2</span>
                </div>
                <div class="step-content">
                    <h3 class="step-title">Plan Your Move</h3>
                    <p class="step-text">Let our team of knowledgeable movers create a customized relocation plan for your unique needs.</p>
                </div>
            </article>

            <!-- Step 3 -->
            <article class="step" role="listitem">
                <div class="step-circle" aria-hidden="true">
                    <span class="step-number">3</span>
                </div>
                <div class="step-content">
                    <h3 class="step-title">Relax</h3>
                    <p class="step-text">Enjoy your day while HB Moving Company handles every aspect of your move with accuracy & care.</p>
                </div>
            </article>
        </div>

        <div class="cta-container">
            <a href="#home" class="cta-button">Get Your Free Quote</a>
        </div>
    </section>

















    <!-- Reviews Section -->
    <section class="reviews" id="reviews">
        <div class="container">
            <div class="section-header fade-in">
                <span class="section-label">Testimonials</span>
                <h2 style="color: #0A2A4A;">What Our Customers Say</h2>
                <p>Join hundreds of satisfied customers who trusted HB Moving Company with their relocation.</p>
            </div>
            <div class="reviews-grid">
                <div class="review-card fade-in">
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"HB Moving Company made our move from Arlington to Fairfax completely stress-free. The team was professional, punctual, and handled our furniture with extreme care. Best Virginia movers we've ever used!"</p>
                    <div class="reviewer-info">
                        <div class="reviewer-avatar">JD</div>
                        <div class="reviewer-details">
                            <h4>James Davidson</h4>
                            <p>Arlington, VA</p>
                        </div>
                    </div>
                </div>
                <div class="review-card fade-in">
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"We hired HB Moving for our office relocation in DC. They were efficient, organized, and had us back in business the next day. Their corporate relocation service is top-notch and fairly priced."</p>
                    <div class="reviewer-info">
                        <div class="reviewer-avatar">SM</div>
                        <div class="reviewer-details">
                            <h4>Sarah Mitchell</h4>
                            <p>Washington DC</p>
                        </div>
                    </div>
                </div>
                <div class="review-card fade-in">
                    <div class="review-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"I was searching for affordable movers near me and found HB Moving. They gave me a transparent quote with no hidden fees. The crew was friendly and worked incredibly fast. Highly recommend!"</p>
                    <div class="reviewer-info">
                        <div class="reviewer-avatar">MR</div>
                        <div class="reviewer-details">
                            <h4>Michael Rodriguez</h4>
                            <p>Silver Spring, MD</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   

    <!-- Trust Badges -->
    <section class="trust-badges">
        <div class="container">
            <div class="badges-grid">
                <div class="badge-item fade-in">
                    <div class="badge-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Licensed & Insured</h3>
                    <p>Full coverage protection</p>
                </div>
                <div class="badge-item fade-in">
                    <div class="badge-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>100% Satisfaction</h3>
                    <p>Guaranteed quality service</p>
                </div>
                <div class="badge-item fade-in">
                    <div class="badge-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3>Secure Handling</h3>
                    <p>Careful with your belongings</p>
                </div>
                <div class="badge-item fade-in">
                    <div class="badge-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>On-Time Delivery</h3>
                    <p>We stick to our schedule</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="blog" id="blog">
        <div class="container">
            <div class="section-header fade-in">
                <span class="section-label">Our Blog</span>
                <h2 style="color: #0A2A4A;">Moving Tips & Resources</h2>
                <p>Expert advice to make your next move smoother and more efficient.</p>
            </div>
            <div class="blog-grid">
                <article class="blog-card fade-in">
                    <div class="blog-image">
                        <img src="https://hb-moving.com/wp-content/uploads/2026/03/img5.jpg" alt="Local moving preparation in Virginia">
                        <span class="blog-category">Moving Tips</span>
                    </div>
                    <div class="blog-content">
                        <div class="blog-date">
                            <i class="far fa-calendar"></i> February 15, 2026
                        </div>
                        <h3>How to Prepare for a Local Move in Virginia</h3>
                        <p>Discover essential tips for organizing your Virginia move, from packing strategies to navigating local regulations and finding the best moving dates...</p>
                        <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card fade-in">
                    <div class="blog-image">
                        <img src="https://hb-moving.com/wp-content/uploads/2026/03/img4.jpg" alt="Office relocation tips">
                        <span class="blog-category">Commercial</span>
                    </div>
                    <div class="blog-content">
                        <div class="blog-date">
                            <i class="far fa-calendar"></i> February 10, 2026
                        </div>
                        <h3>Tips for Stress-Free Office Relocation</h3>
                        <p>Minimize business downtime with our comprehensive guide to office moving. Learn how to coordinate with employees, IT departments, and moving companies...</p>
                        <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card fade-in">
                    <div class="blog-image">
                        <img src="https://hb-moving.com/wp-content/uploads/2026/03/img7.jpg" alt="Choosing best movers in DMV">
                        <span class="blog-category">Guide</span>
                    </div>
                    <div class="blog-content">
                        <div class="blog-date">
                            <i class="far fa-calendar"></i> February 5, 2026
                        </div>
                        <h3>How to Choose the Best Movers in DMV Area</h3>
                        <p>Not all moving companies are created equal. Learn what to look for when selecting a DMV moving company, including licensing, insurance, and reviews...</p>
                        <a href="#" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>
        </div>
    </section>
    <!-- NON SENS -->
    <form id="movingQuoteForm" style=" display: none;">
            <div class="form-group">
                <input type="tel" id="phone" name="phone" required placeholder="Phone Number *">
            </div>
            <div class="form-group">
                <input type="date" id="moveDate" name="Move Date *" required>
            </div>
        </form>
<?php get_footer(); ?>
    
    <script>
        // Sticky Header
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth Scroll for Navigation Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

       // Intersection Observer for Fade-in Animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Form Submission Handler
        document.getElementById('movingQuoteForm').addEventListener('submit', function(e) {
            e.preventDefault();
           
            // Get form data
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
           
            // Here you would typically send the data to your server
            console.log('Form submitted:', data);
           
            // Show success message
            alert('Thank you for your quote request! We will contact you within 24 hours with your free estimate.');
           
            // Reset form
            this.reset();
        });

        // Set minimum date for move date input to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('moveDate').setAttribute('min', today);

        // Mobile Menu Toggle
        const topbutton2 = document.querySelector('.top-button2');
        const topbutton = document.querySelector('.top-button');
        const mobileMenu = document.querySelector('.mobile-menu');
        const navLinks = document.querySelector('.nav-links');

        mobileMenu.addEventListener('click', function() {
            navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
            if (navLinks.style.display === 'flex') {
                navLinks.style.position = 'absolute';
                navLinks.style.top = '100%';
                navLinks.style.left = '0';
                navLinks.style.right = '0';
                navLinks.style.background = 'var(--white)';
                navLinks.style.flexDirection = 'column';
                navLinks.style.padding = '2rem';
                navLinks.style.gap = '1.5rem';
            }
        });

        // Phone number formatting
        document.getElementById('phone').addEventListener('input', function(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
            e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
        });
        document.querySelectorAll(".nav-links a").forEach(link => {
            link.addEventListener("click", function () {
                 navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
            });
        });







        let hbmCurrentStep = 1;
    const hbmTotalSteps = 3;

    function hbmUpdateStepIndicator() {
        // Update circles
        document.querySelectorAll('.hbm-step-circle').forEach((circle, index) => {
            const stepNum = index + 1;
            circle.classList.remove('hbm-active', 'hbm-completed');
            if (stepNum < hbmCurrentStep) {
                circle.classList.add('hbm-completed');
                circle.innerHTML = '✓';
            } else if (stepNum === hbmCurrentStep) {
                circle.classList.add('hbm-active');
                circle.innerHTML = stepNum;
            } else {
                circle.innerHTML = stepNum;
            }
        });

        // Update progress bar
        const progress = ((hbmCurrentStep - 1) / (hbmTotalSteps - 1)) * 100;
        document.getElementById('hbmProgressBar').style.width = progress + '%';

        // Update step title
        document.getElementById('hbmStepTitle').textContent = `Step ${hbmCurrentStep} of ${hbmTotalSteps}`;
    }

    function hbmValidateStep(step) {
        const stepElement = document.querySelector(`.hbm-form-step[data-step="${step}"]`);
        const requiredFields = stepElement.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            const formGroup = field.closest('.hbm-form-group');
            formGroup.classList.remove('hbm-error');

            if (!field.value.trim()) {
                formGroup.classList.add('hbm-error');
                isValid = false;
            } else if (field.type === 'email') {
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(field.value)) {
                    formGroup.classList.add('hbm-error');
                    isValid = false;
                }
            } else if (field.type === 'tel') {
                const phonePattern = /^[\d\s\-\(\)\+]{10,}$/;
                if (!phonePattern.test(field.value.replace(/\s/g, ''))) {
                    formGroup.classList.add('hbm-error');
                    isValid = false;
                }
            }
        });

        return isValid;
    }

    function hbmNextStep(current) {
        if (hbmValidateStep(current)) {
            document.querySelector(`.hbm-form-step[data-step="${current}"]`).classList.remove('hbm-active');
            hbmCurrentStep = current + 1;
            document.querySelector(`.hbm-form-step[data-step="${hbmCurrentStep}"]`).classList.add('hbm-active');
            hbmUpdateStepIndicator();
        }
    }

    function hbmPrevStep(current) {
        document.querySelector(`.hbm-form-step[data-step="${current}"]`).classList.remove('hbm-active');
        hbmCurrentStep = current - 1;
        document.querySelector(`.hbm-form-step[data-step="${hbmCurrentStep}"]`).classList.add('hbm-active');
        hbmUpdateStepIndicator();
    }

    // Remove error on input
    document.querySelectorAll('.hbm-form-group input, .hbm-form-group select, .hbm-form-group textarea').forEach(field => {
        field.addEventListener('input', function() {
            this.closest('.hbm-form-group').classList.remove('hbm-error');
        });
    });

    // Form submission
    document.getElementById('hbmQuoteForm').addEventListener('submit', function(e) {
        e.preventDefault();
        // const formData = {
        //     "name": document.getElementById("hbmFullName").value, "phone": document.getElementById("hbmPhone").value, "email": document.getElementById("hbmEmail").value, "from": document.getElementById("hbmMovingFrom").value, "to": document.getElementById("hbmMovingTo").value, "type": document.getElementById("hbmMoveType").value, "size": document.getElementById("hbmMoveSize").value, "date": document.getElementById("hbmMoveDate").value, "hour": document.getElementById("hbmMoveHour").value, "details": document.getElementById("hbmDetails").value
        // };
        const formData = {
        "name": document.getElementById("hbmFullName").value,
        "phone": document.getElementById("hbmPhone").value,
        "email": document.getElementById("hbmEmail").value,

        "movingFrom": document.getElementById("hbmMovingFrom").value,
        "movingTo": document.getElementById("hbmMovingTo").value,
        "moveType": document.getElementById("hbmMoveType").value,
        "moveSize": document.getElementById("hbmMoveSize").value,

        "date": document.getElementById("hbmMoveDate").value,
        "hour": document.getElementById("hbmMoveHour").value,
        "details": document.getElementById("hbmDetails").value
        };

        console.log(formData);
        if (hbmValidateStep(3)) {   
            // Hide form and show success message
            this.style.display = 'none';
            document.querySelector('.hbm-step-indicator').style.display = 'none';
            document.getElementById('hbmStepTitle').style.display = 'none';
            document.querySelector('.hbm-quote-header').style.display = 'none';
            document.querySelector('.hbm-secure-badge').style.display = 'none';
            document.getElementById('hbmSuccessMessage').classList.add('hbm-active');
        }
        fetch(
            "/api/booking.php", {
                method: "POST",
                headers: {
                "Content-Type": "application/json"
                },
                body: JSON.stringify(formData)
            }
        ).then(res => res.json()).then(data => {
            document.getElementById("hbmSuccessMessage").style.display="block";
        });
    });

    // Set minimum date to today
    document.getElementById('hbmMoveDate').min = new Date().toISOString().split('T')[0];
    document.getElementById('hbmMoveDate').value = new Date().toISOString().split('T')[0];

    // Initialize
    hbmUpdateStepIndicator();  
    </script>





</body>
</html>