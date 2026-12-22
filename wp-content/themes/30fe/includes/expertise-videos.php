<?php
// Expertise videos: ACF fields for single expertise posts, plus the helper that reads them.

// Registered in code so the fields deploy with the theme.
add_action('acf/init', function () {
    acf_add_local_field_group(array(
        'key'      => 'group_expertise_videos',
        'title'    => 'Expertise Videos',
        'location' => array(array(array(
            'param'    => 'post_type',
            'operator' => '==',
            'value'    => 'expertise',
        ))),
        'menu_order' => 5,
        'fields'     => array(array(
            'key'          => 'field_expertise_videos',
            'label'        => 'Videos',
            'name'         => 'expertise_videos',
            'type'         => 'repeater',
            'instructions' => 'Up to 3 videos, shown above the Our Work section. The section is hidden when there are none.',
            'min'          => 0,
            'max'          => 3,
            'layout'       => 'block',
            'button_label' => 'Add Video',
            'sub_fields'   => array(
                array(
                    'key'      => 'field_expertise_video_headline',
                    'label'    => 'Headline',
                    'name'     => 'headline',
                    'type'     => 'text',
                    'required' => 1,
                ),
                array(
                    'key'   => 'field_expertise_video_copy',
                    'label' => 'Copy',
                    'name'  => 'copy',
                    'type'  => 'textarea',
                    'rows'  => 3,
                ),
                array(
                    'key'           => 'field_expertise_video_source',
                    'label'         => 'Video Source',
                    'name'          => 'source',
                    'type'          => 'button_group',
                    'choices'       => array('link' => 'Link', 'file' => 'Uploaded file'),
                    'default_value' => 'link',
                ),
                array(
                    'key'               => 'field_expertise_video_link',
                    'label'             => 'Video Link',
                    'name'              => 'link',
                    'type'              => 'url',
                    'instructions'      => 'YouTube, Vimeo, or a direct link to an MP4 or WebM file',
                    'required'          => 1,
                    'conditional_logic' => array(array(array(
                        'field'    => 'field_expertise_video_source',
                        'operator' => '==',
                        'value'    => 'link',
                    ))),
                ),
                array(
                    'key'               => 'field_expertise_video_file',
                    'label'             => 'Video File',
                    'name'              => 'file',
                    'type'              => 'file',
                    'instructions'      => 'MP4 or WebM',
                    'required'          => 1,
                    'return_format'     => 'url',
                    'mime_types'        => 'mp4,webm',
                    'conditional_logic' => array(array(array(
                        'field'    => 'field_expertise_video_source',
                        'operator' => '==',
                        'value'    => 'file',
                    ))),
                ),
                array(
                    'key'           => 'field_expertise_video_poster',
                    'label'         => 'Cover Image',
                    'name'          => 'poster',
                    'type'          => 'image',
                    'instructions'  => 'Optional, 16:9. YouTube videos use their own thumbnail if this is empty.',
                    'return_format' => 'id',
                    'preview_size'  => 'medium',
                ),
            ),
        )),
    ));
});

// True for a direct link to a video file the browser can play
function theme_is_video_file_url($url) {
    return (bool) preg_match('~^https?://.+\.(mp4|webm)$~i', strtok(trim((string) $url), '?#') ?: '');
}

// Reject links the section can't show, instead of silently leaving the video out
add_filter('acf/validate_value/key=field_expertise_video_link', function ($valid, $value) {
    if ($valid !== true || !$value || theme_is_video_file_url($value) || theme_video_embed($value)) {
        return $valid;
    }
    return 'Use a YouTube or Vimeo link, or a direct link to an MP4 or WebM file.';
}, 10, 2);

// Turn a YouTube or Vimeo URL into an embed URL and default cover image. Null if not recognised.
function theme_video_embed($url) {
    $url = trim((string) $url);

    if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([\w-]{11})~i', $url, $m)) {
        return array(
            'embed'  => 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0&playsinline=1',
            'poster' => 'https://i.ytimg.com/vi/' . $m[1] . '/hqdefault.jpg',
        );
    }

    // Unlisted Vimeo videos carry a hash: vimeo.com/123/abc or player.vimeo.com/video/123?h=abc
    if (preg_match('~vimeo\.com/(?:.*/)?(\d{6,})(?:/([0-9a-f]+)|\?(?:.*&)?h=([0-9a-f]+))?~i', $url, $m)) {
        $hash = !empty($m[3]) ? $m[3] : ($m[2] ?? '');
        return array(
            'embed'  => 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1' . ($hash ? '&h=' . $hash : ''),
            'poster' => '',
        );
    }

    return null;
}

// Playable videos for an expertise post (max 3). Rows without a usable video are dropped.
function theme_get_expertise_videos($post_id) {
    $videos = array();

    foreach ((array) (get_field('expertise_videos', $post_id) ?: array()) as $row) {
        $is_file = ($row['source'] ?? '') === 'file';
        $link    = trim($row['link'] ?? '');
        $file    = $is_file ? ($row['file'] ?? '') : (theme_is_video_file_url($link) ? $link : '');
        $embed   = ($is_file || $file) ? null : theme_video_embed($link);

        if (!$file && !$embed) {
            continue;
        }

        $poster   = !empty($row['poster']) ? wp_get_attachment_image_url($row['poster'], 'large') : '';
        $videos[] = array(
            'headline' => $row['headline'] ?? '',
            'copy'     => $row['copy'] ?? '',
            'file'     => $file,
            'embed'    => $embed ? $embed['embed'] : '',
            'poster'   => $poster ?: ($embed ? $embed['poster'] : ''),
        );
    }

    return array_slice($videos, 0, 3);
}
