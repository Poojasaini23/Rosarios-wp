<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="background-image-section">
    <div class="icon-section-image-1">
        <img src="<?php the_field("icon_image", "option") ?>" alt="">
    </div>

    <div class="container">
        <div class="row home-page-section-1">
            <div class="col-md-6 our-story-section-1-left">
                <img src="<?php the_field("section_1_image") ?>" alt="">
            </div>
            <div class="col-md-6 our-story-section-1-right">
                <div class="story-section-1-content">
                    <?php the_field("section_1_content") ?>
                    <div class="home-page-button">
                        <a href="<?php the_field("section_1_text_url") ?>"><?php the_field("section_1_text") ?></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row contact-tab home-page-section-2">
            <div class="col-md-12 home-page-section-2-left">
                <h2 class="our-story-section-2-title">
                    <?php the_field("section_2_heading") ?>
                </h2>
                <h2 class="contact-title">
                    <img src="<?php the_field("section_2_title");?>" alt="">
                </h2>

                <div class="row contact-tab">
                    <?php if (have_rows('section_2_repeater')) : ?>
                    <?php while (have_rows('section_2_repeater')) : the_row(); ?>
                    <div class="home-page-section-2-description col-md-6">
                        <div class="home-page-section-2-image">
                            <img src="<?php the_sub_field("section_2_image") ?>" alt="">
                        </div>
                        <h3 class="contact-left-title">
                            <?php the_sub_field("section_2_repeater_title");?>
                        </h3>
                        <div class="contact-left-content">
                            <?php the_sub_field("section_2_repeater_content");?>
                        </div>
                        <div class="home-page-button">
                            <a href="<?php the_sub_field("section_2_repeater_button_link") ?>">
                                <?php the_sub_field("section_2_repeater_button_text") ?></a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <div class="our-story-background-image homepage-section-3">
    <div class="container-fluid">
        <div class="row our-story-content-description">
            <div class="col-md-12 mx-auto homepage-section-3-description">
                <div class="our-story-section-2-description">
                    <h2 class="our-story-section-2-title">
                        <?php the_field("section_3_heading") ?>
                    </h2>
                    <h2 class="contact-title">
                        <img src="<?php the_field("section_3_title");?>" alt="">
                    </h2>
                    <div class="home-page-section-3-content">
                        <?php the_field("section_3_content") ?>
                    </div>
                    <div class="wrap"></div>
                    <div class="our-story-border"></div>
                    <div class="container">
                        <div class="row">
                            <div class="slider col-md-12">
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
                        <?php the_field("section_3_second_content") ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->


<div class="container">
    <div class="row home-section-4">
        <div class="col-md-12 home-section-4-image">
            <img src="<?php the_field("section_4_background_image") ?>" alt="">
        </div>
        <div class="col-md-6 home-section-4-left">
            <img src="<?php the_field("section_4_left_image") ?>" alt="">
        </div>
        <div class="col-md-6 home-section-4-right">
            <img src="<?php the_field("section_4_right_image") ?>" alt="">
        </div>
    </div>
</div>



<?php endwhile;
endif; ?>
<?php get_footer() ?>