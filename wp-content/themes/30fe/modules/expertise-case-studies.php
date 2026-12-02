<?php
// modules/expertise-case-studies.php
// "Recent Case Studies" for a single expertise page: latest case studies tagged with this expertise.
$cs_ids = get_posts(array(
    'post_type'      => 'case-studies',
    'post_status'    => 'publish',
    'posts_per_page' => 4,
    'fields'         => 'ids',
    'meta_query'     => array(
        array(
            'key'   => 'expertise',
            'value' => get_the_ID(),
        ),
    ),
));
$cs_heading    = 'Recent Case Studies';
$cs_fullscreen = true;
include get_template_directory() . '/modules/case-studies-section.php';
