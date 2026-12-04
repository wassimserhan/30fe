<?php
/*
Template Name: Case Studies
*/
get_header();

$per_page = 6;

// Editor-controlled fields (ACF, on the page using this template)
$intro         = get_field('intro');
$featured_main = get_field('featured_main');          // Post ID
$featured_more = get_field('featured_more') ?: array(); // Post IDs (up to 3)

// Short excerpt for a case study (project description, else content)
$case_excerpt = function ($post_id) {
    $text = get_field('project_description', $post_id) ?: get_post_field('post_content', $post_id);
    return wp_trim_words(wp_strip_all_tags($text), 18, '...');
};
$cases = new WP_Query(array(
    'post_type'      => 'case-studies',
    'posts_per_page' => $per_page,
    'post_status'    => 'publish',
));
?>

<main class="main-container">
    <section class="case-studies__hero fullscreen">
        <section class="max-width max-padding">
            <h1 class="case-studies__headline"><?php the_title(); ?></h1>
            <?php if ($intro) : ?>
            <p class="case-studies__intro"><?php echo esc_html($intro); ?></p>
            <?php endif; ?>

            <?php if ($featured_main || $featured_more) : ?>
            <h2 class="case-studies__subheadline case-studies__subheadline--featured">Featured Case Studies</h2>

            <?php if ($featured_main) : ?>
            <article class="case-featured">
                <a class="case-featured__figure" href="<?php echo esc_url(get_permalink($featured_main)); ?>"
                    aria-label="<?php echo esc_attr(get_the_title($featured_main)); ?>">
                    <?php if (has_post_thumbnail($featured_main)) : ?>
                    <img class="case-card__image" loading="lazy"
                        src="<?php echo esc_url(get_the_post_thumbnail_url($featured_main, 'large')); ?>"
                        alt="<?php echo esc_attr(get_the_title($featured_main)); ?>">
                    <?php endif; ?>
                </a>
                <a class="case-featured__content case-card__link" href="<?php echo esc_url(get_permalink($featured_main)); ?>">
                    <div class="case-card__content">
                        <?php theme_case_study_card_pill($featured_main); ?>
                        <h3 class="case-card__title"><?php echo esc_html(get_the_title($featured_main)); ?></h3>
                        <p class="case-card__copy"><?php echo esc_html($case_excerpt($featured_main)); ?></p>
                    </div>
                    <span class="case-card__more">
                        Read more
                        <img src="<?php echo get_template_directory_uri(); ?>/images/chevron.svg" width="24" height="24" alt="">
                    </span>
                </a>
            </article>
            <?php endif; ?>

            <?php if ($featured_more) : ?>
            <hr class="case-studies__line">
            <section class="case-studies__grid case-studies__grid--featured">
                <?php foreach (array_slice($featured_more, 0, 3) as $post_id) :
                    $GLOBALS['post'] = get_post($post_id);
                    setup_postdata($GLOBALS['post']);
                    include get_template_directory() . '/modules/case-study-card.php';
                endforeach;
                wp_reset_postdata(); ?>
            </section>
            <?php endif; ?>
            <?php endif; ?>
        </section>
    </section>

    <section class="case-studies fullscreen">
        <section class="max-width max-padding">
            <h2 class="case-studies__subheadline">All Case Studies</h2>

            <?php
            // "General" and "Uncategorized" aren't offered as case study filters
            $cs_categories = array_filter(get_categories(), function ($cat) {
                return !in_array($cat->slug, array('general', 'uncategorized'), true);
            });
            ?>
            <section class="team__search">
                <div class="insights__filter-dropdown" data-action="case_studies_filter"
                    data-grid="#ajax-posts" data-load="#load-more">
                    <div class="insights__select">
                        <span class="insights__selected">Filter By Category</span>
                        <div class="insights__caret"></div>
                    </div>
                    <ul class="insights__menu">
                        <li data-value="all">All Categories</li>
                        <?php foreach ($cs_categories as $cs_cat) : ?>
                        <li data-value="<?php echo esc_attr($cs_cat->slug); ?>"><?php echo esc_html($cs_cat->name); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            </div>

            <section id="ajax-posts" class="case-studies__grid">
                <?php if (!$cases->have_posts()) : ?>
                <p class="case-studies__empty">Case studies coming soon</p>
                <?php endif; ?>
                <?php while ($cases->have_posts()) : $cases->the_post();
                    include get_template_directory() . '/modules/case-study-card.php';
                endwhile;
                wp_reset_postdata(); ?>
            </section>

            <?php if ($cases->found_posts > $per_page) : ?>
            <button id="load-more" class="case-studies__load" data-page="1" data-max="<?php echo (int) $cases->max_num_pages; ?>"
                data-post-type="case-studies"
                data-url="<?php echo admin_url('admin-ajax.php'); ?>">Load More</button>
            <?php endif; ?>
        </section>
    </section>
</main>

<?php get_footer(); ?>
