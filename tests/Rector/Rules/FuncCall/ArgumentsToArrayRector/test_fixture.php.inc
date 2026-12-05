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

?>
