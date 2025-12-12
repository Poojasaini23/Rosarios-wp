<?php /* Template Name: art */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="container">
    <div class="row">
        <div class="col-md-12 art-section">
            <h2><?php the_field("art_section_1_title");?> </h2>
            <?php the_content();?>
        </div>
    </div>

    <?php if (have_rows('section_1_repeater')) : ?>
    <?php while (have_rows('section_1_repeater')) : the_row(); ?>
    <div class="row art-section-1">
        <div class="col-md-3 art-section-left">
            <img src="<?php the_sub_field("section_1_repeater_image");?>" alt="">
        </div>
        <div class="col-md-9 art-section-right">
            <h2><?php the_sub_field("section_1_repeater_title");?></h2>
            <?php the_sub_field("section_1_repeater_content") ;?>
        </div>
    </div>
    <?php endwhile;  ?>
    <?php endif; ?>


    <div class="row art-section-card-2">
        <?php $option = get_field("section_2_option_button");

        if ($option == "Show") { ?>
        <?php if (have_rows('section_2_repeater')) : ?>
        <?php while (have_rows('section_2_repeater')) : the_row(); ?>
        <div class="col-md-4 art-section-2">
            <div class="art-section-2-description">
                <img src="<?php the_sub_field("section_2_repeater_image") ;?>" alt="">
                <h3><?php the_sub_field("section_2_repeater_title") ;?></h3>
            </div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
        <?php }
        if ($option == "Hide") { ?>
        <?php } ?>

    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>