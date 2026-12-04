<?php
// modules/expertise-case-studies.php
// "Recent Case Studies" for a single expertise page: latest case studies in the matching category.

// Match on name, ignoring punctuation and a trailing "s" ("Building & Fire Code(s)")
$cs_normalize = function ($name) {
    $name = strtolower(wp_specialchars_decode(html_entity_decode($name, ENT_QUOTES), ENT_QUOTES));
    return rtrim(preg_replace('/[^a-z0-9]/', '', $name), 's');
};

$cs_title       = $cs_normalize(get_post_field('post_title', get_the_ID()));
$cs_category_id = 0;
foreach (get_categories(array('hide_empty' => false)) as $cs_category) {
    if ($cs_normalize($cs_category->name) === $cs_title) {
        $cs_category_id = $cs_category->term_id;
        break;
    }
}

// No matching category means no section (an unfiltered query would show everything)
$cs_ids = $cs_category_id ? get_posts(array(
    'post_type'      => 'case-studies',
    'post_status'    => 'publish',
    'posts_per_page' => 4,
    'fields'         => 'ids',
    'category__in'   => array($cs_category_id),
)) : array();
$cs_heading    = 'Recent Case Studies';
$cs_fullscreen = true;
include get_template_directory() . '/modules/case-studies-section.php';
