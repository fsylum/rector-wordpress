<?php

$text = strip_tags($html);
$text = strip_tags($html, '<p><a>');
wp_redirect($url);
wp_redirect($url, 301);

?>
-----
<?php

$text = wp_strip_all_tags($html);
$text = strip_tags($html, '<p><a>');
wp_safe_redirect($url);
wp_safe_redirect($url, 301);

?>
