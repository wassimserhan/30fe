<?php
// modules/expertise-case-studies.php
// "Recent Work" for a single expertise page: latest case studies in the matching category.
$cs_ids        = theme_expertise_case_study_ids(get_the_ID());
$cs_heading    = 'Recent Work';
$cs_fullscreen = true;
$cs_anchor     = 'our-work';
include get_template_directory() . '/modules/case-studies-section.php';
