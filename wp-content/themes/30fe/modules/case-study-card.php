<?php
// modules/case-study-card.php – used by case-studies.php and the ajax "load more" handler
$excerpt = get_field('project_description') ?: get_the_content();
?>
<article class="case-card">
    <a href="<?php the_permalink(); ?>" class="case-card__link">
        <figure class="case-card__figure">
            <?php if (has_post_thumbnail()) : ?>
            <img class="case-card__image" loading="lazy" src="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'large')); ?>"
                alt="<?php echo esc_attr(get_the_title()); ?>" title="<?php echo esc_attr(get_the_title()); ?>">
            <?php endif; ?>
        </figure>
        <div class="case-card__content">
            <?php theme_case_study_card_pill(get_the_ID()); ?>
            <h3 class="case-card__title"><?php the_title(); ?></h3>
            <p class="case-card__copy"><?php echo esc_html(wp_trim_words(wp_strip_all_tags($excerpt), 18, '...')); ?></p>
        </div>
        <span class="case-card__more">
            Read more
            <img src="<?php echo get_template_directory_uri(); ?>/images/chevron.svg" width="24" height="24" alt="">
        </span>
    </a>
</article>
