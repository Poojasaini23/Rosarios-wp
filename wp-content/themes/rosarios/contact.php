<?php /* Template Name: contact */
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
                    <img src="<?php the_field("contact_title"); ?>" alt="">
                </div>
                <div class="row contact-tab">
                    <?php if (have_rows('contact_repeater')) : ?>
                    <?php while (have_rows('contact_repeater')) : the_row(); ?>
                    <div class="col-md-6 contact-left-section">
                        <div class="contact-left-description">
                            <div class="contact-left-title">
                                <?php the_sub_field("contact_left_title"); ?>
                            </div>
                            <div class="contact-left-content">
                                <?php the_sub_field("contact_left_content"); ?>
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