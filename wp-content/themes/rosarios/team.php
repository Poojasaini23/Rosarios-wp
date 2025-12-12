<?php /* Template Name: team */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="background-image-section">
    <div class="icon-section-image-1">
        <img src="<?php the_field("icon_image", "option") ?>" alt="">
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-12 page-menu">
                <?php
                        $defaults = array(
                            'menu' => 'Page Menu',
                            'menu_class' => 'nav navbar-nav'
                        );
                        wp_nav_menu($defaults);
                        ?>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="team-section">
                    <h2 class="contact-title">
                        <img src="<?php the_field("title"); ?>" alt="">
                    </h2>
                    <div class="team-content">
                        <?php the_field("content"); ?>
                    </div>
                </div>
                <div class="row">
                    <?php if (have_rows('team_repeater')) : ?>
                    <?php while (have_rows('team_repeater')) : the_row(); ?>

                    <div class="team-card col-md-4 col-sm-6">
                        <div class="team-image">
                            <img src="<?php the_sub_field("image"); ?>" alt="">
                        </div>
                        <div class="team-body">
                            <div class="team-title">
                                <?php the_sub_field("team_title"); ?>
                            </div>
                            <div class="team-name">
                                <?php the_sub_field("team_name"); ?>
                            </div>
                            <div class="team-position">
                                <?php the_sub_field("team_position"); ?>
                            </div>
                            <div class="team-email">
                                <a href="mailto:<?php the_sub_field("team_email"); ?>">
                                    <?php the_sub_field("team_email"); ?>
                                </a>
                            </div>
                            <div class="team-year">
                                <img src="<?php the_sub_field("team_flower_icon"); ?>" alt="">
                                <?php the_sub_field("team_year"); ?>
                            </div>
                        </div>
                    </div>

                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>