<?php

seems_utf8('foo');
wp_print_auto_sizes_contain_css_fix();
remove_action('wp_head', 'wp_print_auto_sizes_contain_css_fix', 1);
$utf8 = _wp_can_use_pcre_u(true);

?>
-----
<?php

wp_is_valid_utf8('foo');
wp_print_auto_sizes_contain_css_fix();
remove_action('wp_head', 'wp_print_auto_sizes_contain_css_fix', 1);
$utf8 = _wp_can_use_pcre_u();

?>
