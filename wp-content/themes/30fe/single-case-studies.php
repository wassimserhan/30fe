<?php
get_header();

$subtitle    = get_field('subtitle');
$description = get_field('project_description');
$completion  = get_field('completion');
$value       = get_field('project_value');
$client      = get_field('client');
$location    = get_field('location');
$methodology = get_field('methodology');
$gallery     = get_field('gallery');
$contact     = get_field('contact'); // Team post ID

// Pill shows the first assigned category (ignoring the default one)
$pill_label = 'Case Study';
foreach (get_the_category() as $category) {
    if ($category->slug !== 'uncategorized') {
        $pill_label = $category->name;
        break;
    }
}

// Pill outline uses the colour of the case study's expertise
$expertise_ids = (array) get_post_meta(get_the_ID(), 'expertise', true);
$expertise_id  = (int) reset($expertise_ids);
$color         = $expertise_id ? get_field('category_color', $expertise_id) : null;
$pill_color    = is_array($color) ? ($color['value'] ?? '') : $color;

$details = array(
    'Completion'    => $completion,
    'Project Value' => $value,
    'Client'        => $client,
    'Location'      => $location,
);
?>

<main class="main-container">

    <!-- Intro -->
    <section class="fullscreen case-study">
        <section class="max-width max-padding case-study__intro">
            <section class="pill"<?php if ($pill_color) : ?>
                style="box-shadow: none; border: 1px solid <?php echo esc_attr($pill_color); ?>;"<?php endif; ?>>
                <p class="pill__label"><?php echo esc_html($pill_label); ?></p>
            </section>
            <h1 class="case-study__title"><?php the_title(); ?></h1>
            <?php if ($subtitle) : ?>
            <h2 class="case-study__subtitle"><?php echo esc_html($subtitle); ?></h2>
            <?php endif; ?>
        </section>
    </section>

    <?php if (has_post_thumbnail()) : ?>
    <figure class="case-study__figure">
        <?php the_post_thumbnail('full', array('class' => 'case-study__image', 'loading' => 'lazy')); ?>
    </figure>
    <?php endif; ?>

    <!-- Description + details -->
    <section class="case-study__body">
        <section class="max-width max-padding case-study__body-inner">
            <?php if ($description) : ?>
            <section class="case-study__row">
                <h3 class="case-study__label">Project description</h3>
                <div class="case-study__description"><?php echo wp_kses_post($description); ?></div>
            </section>
            <?php endif; ?>

            <dl class="case-study__details">
                <?php foreach ($details as $label => $text) :
                    if (!$text) continue; ?>
                <div class="case-study__detail">
                    <dt><?php echo esc_html($label); ?></dt>
                    <dd><?php echo esc_html($text); ?></dd>
                </div>
                <?php endforeach; ?>
            </dl>

            <?php if ($methodology) : ?>
            <hr class="case-study__line">
            <section class="case-study__row">
                <h3 class="case-study__label">Methodology</h3>
                <div class="case-study__methodology"><?php echo wp_kses_post($methodology); ?></div>
            </section>
            <?php endif; ?>
        </section>
    </section>

    <!-- Gallery -->
    <?php if ($gallery) : ?>
    <section class="case-study__gallery">
        <section id="slider2" class="splide splide-form splide-case" data-per-page="2" data-gap="2.4rem"
            aria-label="Project gallery">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php foreach ($gallery as $image) : ?>
                    <li class="splide__slide">
                        <img loading="lazy" src="<?php echo esc_url($image['sizes']['large'] ?? $image['url']); ?>"
                            alt="<?php echo esc_attr($image['alt']); ?>"
                            title="<?php echo esc_attr($image['title']); ?>">
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
    </section>
    <?php endif; ?>

    <!-- Contact -->
    <?php if ($contact) :
        $item  = $contact;
        $name  = get_the_title($item);
        $title = get_field('title', $item);
        $email = get_field('email', $item);
        $card_index = 0; // shows the "Practice Lead" pill
    ?>
    <section class="case-study__contact">
        <section class="case-study__contact-band">
            <?php include get_template_directory() . '/modules/team-card.php'; ?>
        </section>
    </section>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
