<?php
// Sets $label_color for the current post's pill (the last category wins)
foreach ((get_the_category()) as $category) {
    $label_color = theme_category_color($category->cat_name);
}
?>
