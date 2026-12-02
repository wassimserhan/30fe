<?php /* Template Name: Expertise */ ?>

<?php 
get_header();

// Editor-selected case studies (ACF on this page): first = large item, then up to 3 cards
$selected_ids = array_merge(
    array((int) get_field('selected_case_study')),
    (array) get_field('selected_case_studies')
);
?>

<!-- mobile-->


<?php while (have_posts()) {
  the_post();

} ?>

<main class="main-container">
    <section class="expertise-mobile black-bg">
        <section class="max-width max-padding full-height">
            <section class="expertise-mobile__intro">
                <h2 class="expertise__title">Expertise</h2>
                <p class="expertise-mobile__copy"><?php the_content() ?></p>
            </section>
        </section>





        <section class="expertise-mobile__list fullscreen">
            <section class="max-width max-padding">

                <?php 
          $customQuery = new WP_Query(array(
          'posts_per_page' => -1,
          'post_type'=> 'Expertise'
        ));

        while ($customQuery->have_posts()): $customQuery->the_post();

          $color = get_field('category_color');

        ?>
                <a href="<?php echo the_permalink() ?>">
                    <article data-color="<?php echo esc_html($color['value']); ?>"
                        class="expertise-mobile__list-section">

                        <!-- <img src="<?php echo get_template_directory_uri(); ?>/images/image.jpg" alt="image" /> -->



                        <h3 class="expertise-mobile__list-item"><?php the_title() ?></h3>


                        <img class="expertise-mobile__list-item__arrow"
                            src="<?php echo get_template_directory_uri(); ?>/images/white-arrow.svg" width="20"
                            height="20" alt="arrow" tabindex=0>

                    </article>
                </a>
                <?php endwhile ?>

                <?php wp_reset_postdata() ?>

            </section>
        </section>

        <?php $cs_ids = $selected_ids; $cs_heading = 'Selected Case Studies'; include get_template_directory() . '/modules/case-studies-section.php'; ?>

        <?php include get_template_directory() . '/modules/email.php'; ?>
    </section>






    <!-- //desktop -->

    <?php while (have_posts()) {
  the_post();
} ?>
    <section class="expertise fullscreen">
        <section class="max-width expertise__padding">
            <section class="vertical-section">
                <section class="left-column">
                    <section>
                        <h2 class="expertise__title">Expertise</h2>
                        <p class="expertise__copy"><?php the_content() ?></p>
                    </section>
                </section>
                <section class="expertise__list right-column">
                    <?php 
                        $customQuery = new WP_Query(array(
                        'posts_per_page' => -1,
                        'post_type'=> 'Expertise'
                        ));

                            while ($customQuery->have_posts()): $customQuery->the_post();
                            $color = get_field('category_color');
                            ?>
                    <a href="<?php echo the_permalink() ?>">
                        <article data-color="<?php echo esc_html($color['value']); ?>"
                            class="expertise__list-section expertise-hover">
                            <h3 class="expertise__list-item"><?php the_title() ?></h3>
                        </article>
                    </a>
                    <?php endwhile ?>
                    <?php wp_reset_postdata() ?>
                </section>
            </section>
        </section>
        <?php $cs_ids = $selected_ids; $cs_heading = 'Selected Case Studies'; include get_template_directory() . '/modules/case-studies-section.php'; ?>

        <?php include get_template_directory() . '/modules/email.php'; ?>
    </section>

</main>


<?php 
get_footer();
?>