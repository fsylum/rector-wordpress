<?php

get_archives('postbypost', 10);
get_archives();
get_archives('monthly', format: 'option');
$archives = get_archives($type);
get_archives(...$args);
get_archives('a', 'b', 'c', 'd', 'e', 'f', 'g');
get_archives('monthly', unknown: 1);
get_archives(...);
other_function('postbypost', 10);

link_pages('<p>', '</p>');
link_pages();
link_pages('a', 'b', 'number', 'n', 'p', '%', 'file.php');
add_custom_image_header('header_style', 'admin_header_style');
add_custom_image_header('header_style', 'admin_header_style', 'preview');

?>
-----
<?php

wp_get_archives(['type' => 'postbypost', 'limit' => 10]);
wp_get_archives([]);
wp_get_archives(['type' => 'monthly', 'format' => 'option']);
$archives = wp_get_archives(['type' => $type]);
get_archives(...$args);
get_archives('a', 'b', 'c', 'd', 'e', 'f', 'g');
get_archives('monthly', unknown: 1);
get_archives(...);
other_function('postbypost', 10);

wp_link_pages(['before' => '<p>', 'after' => '</p>', 'nextpagelink' => 'next page', 'previouspagelink' => 'previous page']);
wp_link_pages(['before' => '<br />', 'after' => '<br />', 'nextpagelink' => 'next page', 'previouspagelink' => 'previous page']);
wp_link_pages(['before' => 'a', 'after' => 'b', 'next_or_number' => 'number', 'nextpagelink' => 'n', 'previouspagelink' => 'p', 'pagelink' => '%']);
add_theme_support('custom-header', ['wp-head-callback' => 'header_style', 'admin-head-callback' => 'admin_header_style']);
add_theme_support('custom-header', ['wp-head-callback' => 'header_style', 'admin-head-callback' => 'admin_header_style', 'admin-preview-callback' => 'preview']);

?>
