        </div><!-- .container -->
    </div><!-- #content -->

    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="footer-widgets">
                <div class="footer-widget-area">
                    <div class="footer-widget">
                        <h3 class="widget-title"><?php esc_html_e('About Us', 'students-theme'); ?></h3>
                        <p><?php esc_html_e('We are dedicated to providing quality education and managing student information effectively.', 'students-theme'); ?></p>
                    </div>
                </div>
                
                <div class="footer-widget-area">
                    <div class="footer-widget">
                        <h3 class="widget-title"><?php esc_html_e('Quick Links', 'students-theme'); ?></h3>
                        <ul class="footer-menu">
                            <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'students-theme'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/students/')); ?>"><?php esc_html_e('Students', 'students-theme'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/courses/')); ?>"><?php esc_html_e('Courses', 'students-theme'); ?></a></li>
                            <li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Contact', 'students-theme'); ?></a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="footer-widget-area">
                    <div class="footer-widget">
                        <h3 class="widget-title"><?php esc_html_e('Contact Info', 'students-theme'); ?></h3>
                        <div class="contact-info">
                            <p><strong><?php esc_html_e('Address:', 'students-theme'); ?></strong><br>
                            <?php esc_html_e('123 Education Street', 'students-theme'); ?><br>
                            <?php esc_html_e('City, State 12345', 'students-theme'); ?></p>
                            
                            <p><strong><?php esc_html_e('Phone:', 'students-theme'); ?></strong><br>
                            <a href="tel:+1234567890">+1 (234) 567-890</a></p>
                            
                            <p><strong><?php esc_html_e('Email:', 'students-theme'); ?></strong><br>
                            <a href="mailto:info@studentschool.com">info@studentschool.com</a></p>
                        </div>
                    </div>
                </div>
                
                <div class="footer-widget-area">
                    <div class="footer-widget">
                        <h3 class="widget-title"><?php esc_html_e('Follow Us', 'students-theme'); ?></h3>
                        <div class="social-links">
                            <a href="#" class="social-link facebook" aria-label="<?php esc_attr_e('Facebook', 'students-theme'); ?>">
                                <span class="screen-reader-text"><?php esc_html_e('Facebook', 'students-theme'); ?></span>
                            </a>
                            <a href="#" class="social-link twitter" aria-label="<?php esc_attr_e('Twitter', 'students-theme'); ?>">
                                <span class="screen-reader-text"><?php esc_html_e('Twitter', 'students-theme'); ?></span>
                            </a>
                            <a href="#" class="social-link instagram" aria-label="<?php esc_attr_e('Instagram', 'students-theme'); ?>">
                                <span class="screen-reader-text"><?php esc_html_e('Instagram', 'students-theme'); ?></span>
                            </a>
                            <a href="#" class="social-link linkedin" aria-label="<?php esc_attr_e('LinkedIn', 'students-theme'); ?>">
                                <span class="screen-reader-text"><?php esc_html_e('LinkedIn', 'students-theme'); ?></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div><!-- .footer-widgets -->
            
            <div class="site-info">
                <div class="copyright">
                    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'students-theme'); ?></p>
                </div>
                
                <div class="footer-nav">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer-menu',
                        'menu_id'        => 'footer-menu',
                        'menu_class'     => 'footer-nav-menu',
                        'container'      => false,
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ));
                    ?>
                </div>
            </div><!-- .site-info -->
        </div><!-- .container -->
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
