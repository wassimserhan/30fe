<?php
// modules/case-studies-section.php
// Expects: $cs_ids (array of case study post IDs: first = large item, rest = cards),
//          $cs_heading (string), optional $cs_fullscreen (bool), optional $cs_anchor (id for in-page links).
$cs_ids = array_values(array_filter((array) $cs_ids, function ($id) {
    return $id && get_post_status($id) === 'publish';
}));

if ($cs_ids) :
    $cs_main  = get_post(array_shift($cs_ids)); // large featured item
    $cs_cards = array_map('get_post', array_slice($cs_ids, 0, 3));
    $cs_excerpt = function ($post_id) {
        $text = get_field('project_description', $post_id) ?: get_post_field('post_content', $post_id);
        return wp_trim_words(wp_strip_all_tags($text), 18, '...');
    };
?>
<section class="expertise-case-studies<?php echo !empty($cs_fullscreen) ? ' fullscreen' : ''; ?>"<?php echo !empty($cs_anchor) ? ' id="' . esc_attr($cs_anchor) . '"' : ''; ?>>
    <section class="max-width max-padding">
        <header class="expertise-case-studies__header">
            <div class="expertise-case-studies__title">
                <section class="pill">
                    <p class="pill__label">Our Work</p>
                </section>
                <h2 class="expertise-case-studies__headline"><?php echo esc_html($cs_heading); ?></h2>
                <p class="expertise-case-studies__copy">See how our expertise is applied to real projects, challenges, and investigations.</p>
            </div>
            <a class="expertise-case-studies__button" href="<?php echo esc_url(site_url('/our-work')); ?>">View all</a>
        </header>

        <hr class="expertise-case-studies__line">

        <article class="case-featured case-featured--end">
            <a class="case-featured__figure" href="<?php echo esc_url(get_permalink($cs_main)); ?>"
                aria-label="<?php echo esc_attr(get_the_title($cs_main)); ?>">
                <?php if (has_post_thumbnail($cs_main)) : ?>
                <img class="case-card__image" loading="lazy"
                    src="<?php echo esc_url(get_the_post_thumbnail_url($cs_main, 'large')); ?>"
                    alt="<?php echo esc_attr(get_the_title($cs_main)); ?>">
                <?php endif; ?>
            </a>
            <a class="case-featured__content case-card__link" href="<?php echo esc_url(get_permalink($cs_main)); ?>">
                <div class="case-card__content">
                    <?php theme_case_study_card_pill($cs_main->ID); ?>
                    <h3 class="case-card__title"><?php echo esc_html(get_the_title($cs_main)); ?></h3>
                    <p class="case-card__copy"><?php echo esc_html($cs_excerpt($cs_main->ID)); ?></p>
                </div>
                <span class="case-card__more">
                    Read more
                    <img src="<?php echo get_template_directory_uri(); ?>/images/chevron.svg" width="24" height="24" alt="">
                </span>
            </a>
        </article>

        <?php if ($cs_cards) : ?>
        <hr class="expertise-case-studies__line expertise-case-studies__line--cards">
        <section class="case-studies__grid">
            <?php foreach ($cs_cards as $cs_post) :
                $GLOBALS['post'] = $cs_post;
                setup_postdata($cs_post);
                include get_template_directory() . '/modules/case-study-card.php';
            endforeach;
            wp_reset_postdata(); ?>
        </section>
        <?php endif; ?>
    </section>
</section>
<?php endif; wp_reset_postdata(); ?>
