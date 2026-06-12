<?php get_header(); ?>

<section class="hero" id="home">
    <div class="hero-overlay"></div>
    <div class="hero-particles" id="particles"></div>
    <div class="hero-content">
        <h1 class="hero-title animate-up">PUSH YOUR <span>LIMITS</span></h1>
        <p class="hero-subtitle animate-up delay-1">Transform your body. Transform your life.</p>
        <div class="hero-buttons animate-up delay-2">
            <a href="#membership" class="btn btn-primary">Join Now</a>
            <a href="#workouts" class="btn btn-outline">View Plans</a>
        </div>
        <div class="hero-stats animate-up delay-3">
            <div class="stat">
                <span class="stat-number" data-target="500">0</span>+
                <span class="stat-label">Active Members</span>
            </div>
            <div class="stat">
                <span class="stat-number" data-target="15">0</span>+
                <span class="stat-label">Expert Trainers</span>
            </div>
            <div class="stat">
                <span class="stat-number" data-target="10">0</span>+
                <span class="stat-label">Years Experience</span>
            </div>
        </div>
    </div>
    <a href="#about" class="scroll-indicator">
        <i class="fas fa-chevron-down"></i>
    </a>
</section>

<section class="about" id="about">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">WHO WE ARE</span>
            <h2 class="section-title">More Than Just a Gym</h2>
            <div class="section-divider"></div>
        </div>
        <div class="about-grid">
            <div class="about-image reveal-left">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/about-gym.jpg" alt="Gym interior with modern equipment">
                <div class="about-image-badge">
                    <span class="badge-number">10+</span>
                    <span class="badge-text">Years of Excellence</span>
                </div>
            </div>
            <div class="about-content reveal-right">
                <h3>Welcome to <span>MY GYM</span></h3>
                <p>Located in the heart of Mysore, MY GYM is a premier fitness center dedicated to helping you achieve your fitness goals. Our state-of-the-art facility features top-of-the-line equipment, experienced trainers, and a motivating atmosphere.</p>
                <p>Whether you're a beginner or a seasoned athlete, we provide personalized guidance and a supportive community to keep you on track.</p>
                <div class="about-features">
                    <div class="feature"><i class="fas fa-check-circle"></i><span>Modern Equipment</span></div>
                    <div class="feature"><i class="fas fa-check-circle"></i><span>Certified Trainers</span></div>
                    <div class="feature"><i class="fas fa-check-circle"></i><span>AC Environment</span></div>
                    <div class="feature"><i class="fas fa-check-circle"></i><span>Personal Training</span></div>
                    <div class="feature"><i class="fas fa-check-circle"></i><span>Diet Counseling</span></div>
                    <div class="feature"><i class="fas fa-check-circle"></i><span>Flexible Timings</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="gallery" id="gallery">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">OUR SPACE</span>
            <h2 class="section-title">Gym Gallery</h2>
            <div class="section-divider"></div>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item reveal-up">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/weight-zone.jpg" alt="Weight training area">
                <div class="gallery-overlay"><h4>Weight Zone</h4></div>
            </div>
            <div class="gallery-item reveal-up delay-1">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/cardio-zone.jpg" alt="Cardio section">
                <div class="gallery-overlay"><h4>Cardio Zone</h4></div>
            </div>
            <div class="gallery-item reveal-up delay-2">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/group-classes.jpg" alt="Group fitness class">
                <div class="gallery-overlay"><h4>Group Classes</h4></div>
            </div>
            <div class="gallery-item reveal-up">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/personal-training.jpg" alt="Personal training session">
                <div class="gallery-overlay"><h4>Personal Training</h4></div>
            </div>
            <div class="gallery-item reveal-up delay-1">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/crossfit-zone.jpg" alt="CrossFit area">
                <div class="gallery-overlay"><h4>CrossFit Zone</h4></div>
            </div>
            <div class="gallery-item reveal-up delay-2">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/yoga-studio.jpg" alt="Yoga studio">
                <div class="gallery-overlay"><h4>Yoga Studio</h4></div>
            </div>
        </div>
    </div>
</section>

<section class="workouts" id="workouts">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">GET FIT</span>
            <h2 class="section-title">Workout Plans</h2>
            <div class="section-divider"></div>
        </div>
        <div class="workout-tabs">
            <button class="tab-btn active" data-tab="beginner">Beginner</button>
            <button class="tab-btn" data-tab="intermediate">Intermediate</button>
            <button class="tab-btn" data-tab="advanced">Advanced</button>
        </div>
        <div class="tab-content active" id="beginner">
            <div class="workout-plan-grid">
                <div class="workout-card reveal-up">
                    <div class="workout-card-icon"><i class="fas fa-running"></i></div>
                    <div class="workout-day">Monday</div>
                    <h4>Full Body Basics</h4>
                    <ul>
                        <li><span class="exercise">Bodyweight Squats</span> <span class="sets">3 x 12</span></li>
                        <li><span class="exercise">Push-ups</span> <span class="sets">3 x 8</span></li>
                        <li><span class="exercise">Dumbbell Rows</span> <span class="sets">3 x 10</span></li>
                        <li><span class="exercise">Plank Hold</span> <span class="sets">3 x 30s</span></li>
                        <li><span class="exercise">Walking Lunges</span> <span class="sets">3 x 10</span></li>
                    </ul>
                </div>
                <div class="workout-card reveal-up delay-1">
                    <div class="workout-card-icon"><i class="fas fa-dumbbell"></i></div>
                    <div class="workout-day">Wednesday</div>
                    <h4>Upper Body Focus</h4>
                    <ul>
                        <li><span class="exercise">Dumbbell Press</span> <span class="sets">3 x 10</span></li>
                        <li><span class="exercise">Lat Pulldown</span> <span class="sets">3 x 10</span></li>
                        <li><span class="exercise">Shoulder Press</span> <span class="sets">3 x 10</span></li>
                        <li><span class="exercise">Bicep Curls</span> <span class="sets">3 x 12</span></li>
                        <li><span class="exercise">Tricep Pushdown</span> <span class="sets">3 x 12</span></li>
                    </ul>
                </div>
                <div class="workout-card reveal-up delay-2">
                    <div class="workout-card-icon"><i class="fas fa-heartbeat"></i></div>
                    <div class="workout-day">Friday</div>
                    <h4>Lower Body & Core</h4>
                    <ul>
                        <li><span class="exercise">Leg Press</span> <span class="sets">3 x 12</span></li>
                        <li><span class="exercise">Leg Curls</span> <span class="sets">3 x 12</span></li>
                        <li><span class="exercise">Calf Raises</span> <span class="sets">3 x 15</span></li>
                        <li><span class="exercise">Crunches</span> <span class="sets">3 x 15</span></li>
                        <li><span class="exercise">Dead Bug</span> <span class="sets">3 x 10</span></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="tab-content" id="intermediate">
            <div class="workout-plan-grid">
                <div class="workout-card reveal-up">
                    <div class="workout-card-icon"><i class="fas fa-fire"></i></div>
                    <div class="workout-day">Mon/Thu</div>
                    <h4>Push Day</h4>
                    <ul>
                        <li><span class="exercise">Bench Press</span> <span class="sets">4 x 8</span></li>
                        <li><span class="exercise">Overhead Press</span> <span class="sets">4 x 8</span></li>
                        <li><span class="exercise">Incline DB Press</span> <span class="sets">3 x 10</span></li>
                        <li><span class="exercise">Cable Flyes</span> <span class="sets">3 x 12</span></li>
                        <li><span class="exercise">Lateral Raises</span> <span class="sets">4 x 12</span></li>
                    </ul>
                </div>
                <div class="workout-card reveal-up delay-1">
                    <div class="workout-card-icon"><i class="fas fa-bolt"></i></div>
                    <div class="workout-day">Tue/Fri</div>
                    <h4>Pull Day</h4>
                    <ul>
                        <li><span class="exercise">Deadlift</span> <span class="sets">4 x 6</span></li>
                        <li><span class="exercise">Barbell Rows</span> <span class="sets">4 x 8</span></li>
                        <li><span class="exercise">Pull-ups</span> <span class="sets">3 x 8</span></li>
                        <li><span class="exercise">Face Pulls</span> <span class="sets">3 x 15</span></li>
                        <li><span class="exercise">Hammer Curls</span> <span class="sets">3 x 12</span></li>
                    </ul>
                </div>
                <div class="workout-card reveal-up delay-2">
                    <div class="workout-card-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="workout-day">Wed/Sat</div>
                    <h4>Legs Day</h4>
                    <ul>
                        <li><span class="exercise">Barbell Squats</span> <span class="sets">4 x 8</span></li>
                        <li><span class="exercise">Romanian DL</span> <span class="sets">4 x 8</span></li>
                        <li><span class="exercise">Leg Press</span> <span class="sets">3 x 10</span></li>
                        <li><span class="exercise">Leg Curls</span> <span class="sets">3 x 12</span></li>
                        <li><span class="exercise">Calf Raises</span> <span class="sets">4 x 15</span></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="tab-content" id="advanced">
            <div class="workout-plan-grid">
                <div class="workout-card reveal-up">
                    <div class="workout-card-icon"><i class="fas fa-dragon"></i></div>
                    <div class="workout-day">Day 1-2</div>
                    <h4>Power Upper</h4>
                    <ul>
                        <li><span class="exercise">Heavy Bench</span> <span class="sets">5 x 5</span></li>
                        <li><span class="exercise">Weighted Dips</span> <span class="sets">4 x 8</span></li>
                        <li><span class="exercise">BB Rows Heavy</span> <span class="sets">5 x 5</span></li>
                        <li><span class="exercise">Weighted Pull-ups</span> <span class="sets">4 x 6</span></li>
                        <li><span class="exercise">Farmers Walk</span> <span class="sets">3 x 40m</span></li>
                    </ul>
                </div>
                <div class="workout-card reveal-up delay-1">
                    <div class="workout-card-icon"><i class="fas fa-meteor"></i></div>
                    <div class="workout-day">Day 3-4</div>
                    <h4>Power Lower</h4>
                    <ul>
                        <li><span class="exercise">Heavy Squats</span> <span class="sets">5 x 5</span></li>
                        <li><span class="exercise">Deadlifts</span> <span class="sets">5 x 3</span></li>
                        <li><span class="exercise">Bulgarian Split</span> <span class="sets">4 x 8</span></li>
                        <li><span class="exercise">Box Jumps</span> <span class="sets">4 x 6</span></li>
                        <li><span class="exercise">Sled Pushes</span> <span class="sets">3 x 30m</span></li>
                    </ul>
                </div>
                <div class="workout-card reveal-up delay-2">
                    <div class="workout-card-icon"><i class="fas fa-skull-crossbones"></i></div>
                    <div class="workout-day">Day 5-6</div>
                    <h4>Hypertrophy Burn</h4>
                    <ul>
                        <li><span class="exercise">DB Incline</span> <span class="sets">4 x 12</span></li>
                        <li><span class="exercise">Cable Crossovers</span> <span class="sets">4 x 15</span></li>
                        <li><span class="exercise">Giant Set Arms</span> <span class="sets">4 x 15</span></li>
                        <li><span class="exercise">Drop Set Shoulders</span> <span class="sets">3 x failure</span></li>
                        <li><span class="exercise">HIIT Finisher</span> <span class="sets">15 min</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="membership" id="membership">
    <div class="container">
        <div class="section-header light">
            <span class="section-tag">PRICING</span>
            <h2 class="section-title">Membership Plans</h2>
            <div class="section-divider"></div>
        </div>
        <div class="pricing-grid">
            <div class="pricing-card reveal-up">
                <div class="pricing-card-header">
                    <h3>Monthly</h3>
                    <div class="price">
                        <span class="currency">&#8377;</span>
                        <span class="amount"><?php echo esc_html(get_theme_mod('mygym_monthly_price', '1,500')); ?></span>
                        <span class="period">/month</span>
                    </div>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> Full Gym Access</li>
                    <li><i class="fas fa-check"></i> Locker Room</li>
                    <li><i class="fas fa-check"></i> Basic Workout Plan</li>
                    <li><i class="fas fa-check"></i> AC Environment</li>
                    <li class="disabled"><i class="fas fa-times"></i> Personal Trainer</li>
                    <li class="disabled"><i class="fas fa-times"></i> Diet Plan</li>
                </ul>
                <a href="#contact" class="btn btn-pricing">Get Started</a>
            </div>
            <div class="pricing-card popular reveal-up delay-1">
                <div class="popular-badge">Most Popular</div>
                <div class="pricing-card-header">
                    <h3>Quarterly</h3>
                    <div class="price">
                        <span class="currency">&#8377;</span>
                        <span class="amount"><?php echo esc_html(get_theme_mod('mygym_quarterly_price', '3,000')); ?></span>
                        <span class="period">/3 months</span>
                    </div>
                    <div class="save-badge">Save &#8377;1,500</div>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> Full Gym Access</li>
                    <li><i class="fas fa-check"></i> Locker Room</li>
                    <li><i class="fas fa-check"></i> Custom Workout Plan</li>
                    <li><i class="fas fa-check"></i> AC Environment</li>
                    <li><i class="fas fa-check"></i> Personal Trainer</li>
                    <li class="disabled"><i class="fas fa-times"></i> Diet Plan</li>
                </ul>
                <a href="#contact" class="btn btn-pricing">Get Started</a>
            </div>
            <div class="pricing-card reveal-up delay-2">
                <div class="pricing-card-header">
                    <h3>Yearly</h3>
                    <div class="price">
                        <span class="currency">&#8377;</span>
                        <span class="amount"><?php echo esc_html(get_theme_mod('mygym_yearly_price', '8,000')); ?></span>
                        <span class="period">/year</span>
                    </div>
                    <div class="save-badge">Save &#8377;10,000</div>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> Full Gym Access</li>
                    <li><i class="fas fa-check"></i> Locker Room</li>
                    <li><i class="fas fa-check"></i> Custom Workout Plan</li>
                    <li><i class="fas fa-check"></i> AC Environment</li>
                    <li><i class="fas fa-check"></i> Personal Trainer</li>
                    <li><i class="fas fa-check"></i> Diet Plan</li>
                </ul>
                <a href="#contact" class="btn btn-pricing">Get Started</a>
            </div>
        </div>
    </div>
</section>

<section class="trainers" id="trainers">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">EXPERTS</span>
            <h2 class="section-title">Our Trainers</h2>
            <div class="section-divider"></div>
        </div>
        <div class="trainers-grid">
            <div class="trainer-card reveal-up">
                <div class="trainer-image">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/trainer1.jpg" alt="Strength trainer">
                </div>
                <div class="trainer-info">
                    <h4>Rajesh Kumar</h4>
                    <span>Strength & Conditioning</span>
                    <div class="trainer-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                    </div>
                </div>
            </div>
            <div class="trainer-card reveal-up delay-1">
                <div class="trainer-image">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/trainer2.jpg" alt="Yoga trainer">
                </div>
                <div class="trainer-info">
                    <h4>Priya Sharma</h4>
                    <span>Yoga & Flexibility</span>
                    <div class="trainer-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                    </div>
                </div>
            </div>
            <div class="trainer-card reveal-up delay-2">
                <div class="trainer-image">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/trainer3.jpg" alt="Cardio trainer">
                </div>
                <div class="trainer-info">
                    <h4>Vikram Reddy</h4>
                    <span>Cardio & HIIT Specialist</span>
                    <div class="trainer-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                    </div>
                </div>
            </div>
            <div class="trainer-card reveal-up delay-3">
                <div class="trainer-image">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/trainer4.jpg" alt="CrossFit trainer">
                </div>
                <div class="trainer-info">
                    <h4>Anitha Rao</h4>
                    <span>CrossFit & Nutrition</span>
                    <div class="trainer-social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="schedule" id="schedule">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">TIMINGS</span>
            <h2 class="section-title">Class Schedule</h2>
            <div class="section-divider"></div>
        </div>
        <div class="schedule-table-wrapper reveal-up">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Monday</th>
                        <th>Tuesday</th>
                        <th>Wednesday</th>
                        <th>Thursday</th>
                        <th>Friday</th>
                        <th>Saturday</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="time-cell">6:00 AM</td>
                        <td>Yoga</td>
                        <td>CrossFit</td>
                        <td>Yoga</td>
                        <td>CrossFit</td>
                        <td>Yoga</td>
                        <td>HIIT</td>
                    </tr>
                    <tr>
                        <td class="time-cell">8:00 AM</td>
                        <td>Strength</td>
                        <td>Cardio</td>
                        <td>Strength</td>
                        <td>Cardio</td>
                        <td>Strength</td>
                        <td>Zumba</td>
                    </tr>
                    <tr>
                        <td class="time-cell">10:00 AM</td>
                        <td>Zumba</td>
                        <td>Flexibility</td>
                        <td>Zumba</td>
                        <td>Flexibility</td>
                        <td>Zumba</td>
                        <td>Open Gym</td>
                    </tr>
                    <tr>
                        <td class="time-cell">5:00 PM</td>
                        <td>HIIT</td>
                        <td>Strength</td>
                        <td>HIIT</td>
                        <td>Strength</td>
                        <td>HIIT</td>
                        <td>CrossFit</td>
                    </tr>
                    <tr>
                        <td class="time-cell">7:00 PM</td>
                        <td>Cardio</td>
                        <td>Yoga</td>
                        <td>Cardio</td>
                        <td>Yoga</td>
                        <td>Cardio</td>
                        <td>Open Gym</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="testimonials" id="testimonials">
    <div class="container">
        <div class="section-header light">
            <span class="section-tag">REVIEWS</span>
            <h2 class="section-title">What Our Members Say</h2>
            <div class="section-divider"></div>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card reveal-up">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p>"MY GYM completely transformed my fitness journey. The trainers are incredibly supportive and the equipment is top-notch. Best gym in Mysore!"</p>
                <div class="testimonial-author">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/member1.jpg" alt="Member">
                    <div>
                        <h5>Arun Prasad</h5>
                        <span>Member since 2022</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card reveal-up delay-1">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p>"The personal training sessions here are amazing. My trainer helped me lose 15kg in 6 months. The quarterly plan is great value for money!"</p>
                <div class="testimonial-author">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/member2.jpg" alt="Member">
                    <div>
                        <h5>Sneha Patil</h5>
                        <span>Member since 2023</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card reveal-up delay-2">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                </div>
                <p>"Clean facility, friendly staff, and a great community vibe. The yearly membership is a steal at just 8000. Highly recommended!"</p>
                <div class="testimonial-author">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/member3.jpg" alt="Member">
                    <div>
                        <h5>Deepak Rao</h5>
                        <span>Member since 2021</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="contact" id="contact">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">REACH US</span>
            <h2 class="section-title">Get In Touch</h2>
            <div class="section-divider"></div>
        </div>
        <div class="contact-grid">
            <div class="contact-info reveal-left">
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4>Address</h4>
                        <p>663, 10th Cross,<br>Mysore, Karnataka</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                    <div>
                        <h4>Phone</h4>
                        <p><a href="tel:+919242110336"><?php echo esc_html(get_theme_mod('mygym_phone', '9242110336')); ?></a></p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <h4>Working Hours</h4>
                        <p>Mon - Sat: 5:30 AM - 10:00 PM<br>Sunday: 6:00 AM - 12:00 PM</p>
                    </div>
                </div>
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3888.5!2d76.6554!3d12.2958!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTPCsDE3JzQ0LjkiTiA3NsKwMzknMTkuNCJF!5e0!3m2!1sen!2sin!4v1" width="100%" height="250" style="border:0; border-radius: 12px;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
            <div class="contact-form reveal-right">
                <form id="contactForm">
                    <div class="form-group">
                        <input type="text" id="name" name="name" required>
                        <label for="name">Your Name</label>
                    </div>
                    <div class="form-group">
                        <input type="tel" id="phone" name="phone" required>
                        <label for="phone">Phone Number</label>
                    </div>
                    <div class="form-group">
                        <select id="plan" name="plan" required>
                            <option value="" disabled selected></option>
                            <option value="monthly">Monthly - &#8377;<?php echo esc_html(get_theme_mod('mygym_monthly_price', '1,500')); ?></option>
                            <option value="quarterly">Quarterly - &#8377;<?php echo esc_html(get_theme_mod('mygym_quarterly_price', '3,000')); ?></option>
                            <option value="yearly">Yearly - &#8377;<?php echo esc_html(get_theme_mod('mygym_yearly_price', '8,000')); ?></option>
                        </select>
                        <label for="plan">Select Plan</label>
                    </div>
                    <div class="form-group">
                        <textarea id="message" name="message" rows="4" required></textarea>
                        <label for="message">Your Message</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">
                        <span>Send Enquiry</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
