<!-- footer -->
<?php wp_footer(); ?>

<footer>
    <div class="container">
        <div class="row footer-section">
            <div class="col-md-3 footer-content-section">
                <h2 class="footer-title">
                    <?php the_field("link_title", "option");?>
                </h2>
                <div class="footer-content">
                    <?php
                            $defaults = array(
                                'menu' => 'footer menu',
                                'menu_class' => 'nav navbar-nav'
                            );
                            wp_nav_menu($defaults);
                        ?>
                </div>
            </div>
            <div class="col-md-4 footer-content-section">
                <h2 class="footer-title">
                    <?php the_field("menu_title", "option");?>
                </h2>
                <div class="row">
                    <?php if ( have_rows('menu_repeater', "option") ) : ?>
                    <?php while( have_rows('menu_repeater', "option") ) : the_row(); ?>
                    <div class="col-md-6 footer-section-2">
                        <h3 class="footer-title-second">
                            <?php the_sub_field("repeater_title");?>
                        </h3>
                        <div class="footer-content">
                            <?php if ( have_rows('repeater_menu') ) : ?>
                            <?php while( have_rows('repeater_menu') ) : the_row(); ?>
                            <div class="footer-menu-section">
                                <a target="_blank" href="<?php the_sub_field('text_link'); ?>">
                                    <?php the_sub_field('text'); ?>
                                </a>
                            </div>
                            <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-5 footer-menu-section-4">
                <div class="row">
                    <?php if ( have_rows('footer_right_section_repeater', "option") ) : ?>
                    <?php while( have_rows('footer_right_section_repeater', "option") ) : the_row(); ?>
                    <div class="col-lg-6 footer-content-section">
                        <h2 class="footer-title">
                            <?php the_sub_field("footer_right_title", "option");?>
                        </h2>
                        <div class="footer-content">
                            <?php the_sub_field('footer_right_content', "option"); ?>
                        </div>
                        <div class="socia-site-icons row">
                            <?php $Case = get_sub_field('social_media_repeater', "options");
                                if (is_array($Case)) {
                                    foreach ($Case as $Case_list) {
                                ?>
                            <div class="social-icon-app">
                                <a target="_blank" href="<?php echo $Case_list['social_media_repeater_link']; ?>">
                                    <img src="<?php echo $Case_list['social_media_repeater_icon']; ?>" alt="">
                                </a>
                            </div>
                            <?php
                                    }
                                }
                            ?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                    <div class="col-md-12">
                        <div class="footer-button">
                            <a href="<?php the_field('footer_button_link', "option"); ?>">
                                <?php the_field('footer_button_text', "option"); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row footer-bottom-section">
            <div class="col-md-6 footer-bottom-left-content footer-bottom">
                <?php the_field('footer_bottom_left', "option"); ?>
            </div>
            <div class="col-md-6 footer-bottom-right-content footer-bottom">
                <?php the_field('footer_bottom_right', "option"); ?>
            </div>
        </div>
    </div>
</footer>

</body>

</html>