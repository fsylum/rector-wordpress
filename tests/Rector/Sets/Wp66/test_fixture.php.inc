<?php

$foo = wp_interactivity_process_directives_of_interactive_blocks($bar);
$foo = wp_render_elements_support($bar);

remove_filter('pre_render_block', 'wp_render_elements_support_styles');
add_filter('pre_render_block', 'wp_render_elements_support_styles', 10, 2);

?>
-----
<?php

$foo = $bar;
$foo = $bar;

remove_filter('render_block_data', 'wp_render_elements_support_styles');
add_filter('render_block_data', 'wp_render_elements_support_styles');

?>
