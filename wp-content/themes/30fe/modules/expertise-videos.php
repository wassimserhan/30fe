<?php
// modules/expertise-videos.php
// Video version of the homepage accordion, for a single expertise page. Hidden without videos.
$ev_videos = theme_get_expertise_videos(get_the_ID());
$ev_color  = get_field('category_color');
// Black, this page's expertise colour, taupe
$ev_colors = array('black-bg', (!empty($ev_color['label']) ? $ev_color['label'] : 'blue') . '-bg', 'taupe-bg');

if ($ev_videos) : ?>
<section class="expertise-videos fullscreen" id="media" aria-labelledby="media-headline">
    <section class="max-width max-padding">
        <header class="expertise-videos__header">
            <h2 class="expertise-videos__headline" id="media-headline">Media</h2>
            <p class="expertise-videos__copy">An inside look at our investigative approach.</p>
        </header>
        <div class="video-accordion" style="--video-count: <?php echo count($ev_videos); ?>">
            <?php foreach ($ev_videos as $ev_i => $ev_video) :
                $ev_active = $ev_i === 0; ?>
            <article class="video-accordion__item <?php echo esc_attr($ev_colors[$ev_i]) . ($ev_active ? ' active' : ''); ?>">
                <button type="button" class="video-accordion__tab"
                    aria-expanded="<?php echo $ev_active ? 'true' : 'false'; ?>"
                    aria-controls="expertise-video-<?php echo $ev_i; ?>">
                    <span class="video-accordion__number"><?php echo '0' . ($ev_i + 1); ?></span>
                    <span class="video-accordion__label"><?php echo esc_html($ev_video['headline']); ?></span>
                </button>
                <div class="video-accordion__body" id="expertise-video-<?php echo $ev_i; ?>">
                    <div>
                        <h3 class="video-accordion__headline"><?php echo esc_html($ev_video['headline']); ?></h3>
                        <?php if ($ev_video['copy']) : ?>
                        <p class="video-accordion__copy"><?php echo nl2br(esc_html($ev_video['copy'])); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="video-accordion__media">
                        <?php if ($ev_video['file']) : ?>
                        <video controls playsinline preload="metadata" src="<?php echo esc_url($ev_video['file']); ?>"
                            <?php if ($ev_video['poster']) : ?>poster="<?php echo esc_url($ev_video['poster']); ?>"<?php endif; ?>
                            aria-label="<?php echo esc_attr($ev_video['headline']); ?>"></video>
                        <?php else : ?>
                        <button type="button" class="video-accordion__play"
                            data-embed="<?php echo esc_url($ev_video['embed']); ?>"
                            data-title="<?php echo esc_attr($ev_video['headline']); ?>"
                            aria-label="<?php echo esc_attr('Play video: ' . $ev_video['headline']); ?>">
                            <?php if ($ev_video['poster']) : ?>
                            <img loading="lazy" src="<?php echo esc_url($ev_video['poster']); ?>" alt="">
                            <?php endif; ?>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
</section>
<?php endif; ?>
