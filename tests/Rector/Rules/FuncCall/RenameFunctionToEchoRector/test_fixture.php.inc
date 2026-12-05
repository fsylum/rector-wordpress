<?php

// Index link
index_rel_link();
start_post_rel_link('%title', true);
$link = start_post_rel_link();
add_action('wp_head', 'index_rel_link');
$callback = index_rel_link(...);

?>
-----
<?php

// Index link
echo get_index_rel_link();
echo get_boundary_post_rel_link('%title', true);
$link = start_post_rel_link();
add_action('wp_head', 'index_rel_link');
$callback = index_rel_link(...);

?>
