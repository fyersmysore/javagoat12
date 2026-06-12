
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo"><i class="fas fa-dumbbell"></i> <?php bloginfo('name'); ?></a>
                <p><?php bloginfo('description'); ?> Your premier fitness destination in Mysore. Transform your body and mind with expert guidance and world-class facilities.</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'fallback_cb'    => false,
                    'items_wrap'     => '<ul>%3$s</ul>',
                ));
                ?>
            </div>
            <div class="footer-links">
                <h4>Programs</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>#workouts">Strength Training</a></li>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>#workouts">Cardio Fitness</a></li>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>#workouts">CrossFit</a></li>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>#workouts">Yoga</a></li>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>#workouts">HIIT</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h4>Contact Info</h4>
                <p><i class="fas fa-map-marker-alt"></i> 663, 10th Cross, Mysore</p>
                <p><i class="fas fa-phone-alt"></i> <a href="tel:+919242110336">9242110336</a></p>
                <p><i class="fas fa-clock"></i> Mon-Sat: 5:30AM - 10PM</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> MY GYM, Mysore. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<a href="#" class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
</a>

<?php wp_footer(); ?>
</body>
</html>
