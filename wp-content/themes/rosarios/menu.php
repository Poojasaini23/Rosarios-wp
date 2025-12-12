<?php /* Template Name: menu */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="background-image-section">
    <div class="icon-section-image-1">
        <img src="<?php the_field("icon_image", "option") ?>" alt="">
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="contact-title contact-image-title">
                    <img src="<?php the_field("title"); ?>" alt="">
                </div>
                <div class="row menu-section">
                    <?php if (have_rows('repeater')) : ?>
                    <?php while (have_rows('repeater')) : the_row(); ?>
                    <?php $option = get_sub_field("option_button");

                                    if ($option == "URL") { ?>
                    <div class="col-md-3 col-sm-6 contact-left-section">
                        <a target="_blank" href="<?php the_sub_field("url"); ?>">
                            <div class="contact-image-icon">
                                <img src="<?php the_sub_field("image"); ?>" alt="">
                            </div>
                        </a>
                    </div>
                    <?php }

                                    if ($option == "PDF") { ?>
                    <div class="col-md-3 col-sm-6 contact-left-section">
                        <a target="_blank" href="<?php the_sub_field("pdf"); ?>">
                            <div class="contact-image-icon">
                                <img src="<?php the_sub_field("image"); ?>" alt="">
                            </div>
                        </a>
                    </div>
                    <?php } ?>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>