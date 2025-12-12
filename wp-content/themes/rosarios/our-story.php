<?php /* Template Name: our-story */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="background-image-section">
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

    <div class="container our-story-section-1">
        <?php $cn = 0;
    if (have_rows('section_repeater')) : ?>
        <?php while (have_rows('section_repeater')) : the_row(); ?>

        <div class="row <?php echo $cn % 2 == 0 ? 'cn-left' : 'cn-right ' ?>">

            <?php if ($cn % 2 === 0) {
                ?>
            <div class="col-md-6 our-story-section-1-left">
                <img src="<?php the_sub_field("image") ?>" alt="">
            </div>
            <div class="col-md-6 our-story-section-1-right">
                <div class="story-section-1-content">
                    <?php the_sub_field("content") ?>
                </div>
            </div>
            <?php } ?>

            <?php if ($cn % 2 !== 0) {
                ?>
            <div class="col-md-6 our-story-section-1-right">
                <div class="story-section-1-content">
                    <?php the_sub_field("content") ?>
                </div>
            </div>
            <div class="col-md-6 our-story-section-1-left">
                <img src="<?php the_sub_field("image") ?>" alt="">
            </div>
            <?php } ?>
        </div>

        <?php $cn++ ?>
        <?php endwhile;  ?>
        <?php endif; ?>
    </div>
    <div class="icon-section-image-2">
        <img src="<?php the_field("icon_image", "option") ?>" alt="">
    </div>
</div>

<div class="our-story-background-image our-story-background-section-2"
    style="background-image: url('<?php the_field("background_image") ?>');">
    <img src="<?php the_field("background_image") ?>" alt="" class="our-story-image-section-2">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto our-story-section-2">
                <div class="our-story-section-2-description">
                    <h2 class="our-story-section-2-title">
                        <?php the_field("section_2_heading") ?>
                    </h2>
                    <h2 class="contact-title">
                        <img src="<?php the_field("section_2_title");?>" alt="">
                    </h2>
                    <div class="our-story-section-2-image">
                        <img src="<?php the_field("section_2_image") ?>" alt="">
                    </div>
                    <div class="our-story-section-2-content">
                        <?php the_field("section_2_content") ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="background-image-section">
    <div class="icon-section-image-1">
        <img src="<?php the_field("icon_image", "option") ?>" alt="">
    </div>
    <div class="container our-story-section-3">
        <?php $cn = 0;
    if (have_rows('section_3_repeater')) : ?>
        <?php while (have_rows('section_3_repeater')) : the_row(); ?>

        <div class="row <?php echo $cn % 2 == 0 ? 'cn-left' : 'cn-right ' ?>">

            <?php if ($cn % 2 === 0) {
                ?>
            <div class="col-md-6 our-story-section-1-left">
                <img src="<?php the_sub_field("section_3_image") ?>" alt="">
            </div>
            <div class="col-md-6 our-story-section-1-right">
                <div class="story-section-1-content">
                    <?php the_sub_field("section_3_content") ?>
                </div>
            </div>
            <?php } ?>

            <?php if ($cn % 2 !== 0) {
                ?>
            <div class="col-md-6 our-story-section-1-right">
                <div class="story-section-1-content">
                    <?php the_sub_field("section_3_content") ?>
                </div>
            </div>
            <div class="col-md-6 our-story-section-1-left">
                <img src="<?php the_sub_field("section_3_image") ?>" alt="">
            </div>
            <?php } ?>
        </div>

        <?php $cn++ ?>
        <?php endwhile;  ?>
        <?php endif; ?>
    </div>
    <div class="icon-section-image-2">
        <img src="<?php the_field("icon_image", "option") ?>" alt="">
    </div>
</div>


<div class="our-story-background-image homepage-section-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 homepage-section-3-description">
                <div class="our-story-section-2-description">
                    <h2 class="our-story-section-2-title">
                        <?php the_field("section_5_heading") ?>
                    </h2>
                    <h2 class="contact-title">
                        <img src="<?php the_field("section_5_title");?>" alt="">
                    </h2>
                    <div class="home-page-section-3-content">
                        <?php the_field("section_5_content") ?>
                    </div>
                    <div class="wrap"></div>
                    <div class="our-story-border"></div>
                    <div class="container">
                        <div class="row">
                            <div class="slider">
                                <?php if (have_rows('slider_section')) : ?>
                                <?php while (have_rows('slider_section')) : the_row(); ?>
                                <div class="item">
                                    <img src="<?php the_sub_field("slider_image") ;?>" alt="">
                                </div>
                                <?php endwhile;  ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="home-section-3-second-content">
                        <?php the_field("section_5_second_content") ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<div class="deliver-section-2">
    <img src="<?php the_field("section_4_background_image");?>" alt="">
</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>