<?php /* Template Name: deliver */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="container">
    <div class="row">
        <div class="col-md-12 deliver-banner-image"
            style="background-image: url('<?php the_field("deliver_background_image");?>');">
            <div class="deliver-section">
                <h2 class="contact-title">
                    <img src="<?php the_field("deliver_title");?>" alt="">
                </h2>

                <?php if ( have_rows('deliver_repeater') ) : ?>
                <?php while( have_rows('deliver_repeater') ) : the_row(); ?>

                <div class="deliver-section-description">
                    <h3 class="deliver-title">
                        <?php the_sub_field("deliver_repeater_title");?>
                    </h3>
                    <div class="deliver-content">
                        <a href="<?php the_sub_field("deliver_repeater_url");?>">
                            <img src="<?php the_sub_field("deliver_repeater_image");?>" alt="">
                        </a>
                    </div>
                </div>

                <?php endwhile; ?>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>


<div class="deliver-section-2">
    <img src="<?php the_field("deliver_bottom_image");?>" alt="">
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>