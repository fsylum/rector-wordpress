<?php

$foo = ['foo'];
$bar = ['bar'];

_excerpt_render_inner_columns_blocks(['foo'], ['bar']);
_excerpt_render_inner_columns_blocks($foo, $bar);
add_filter('user_erasure_complete_email_subject', 'my_subject', 10, 3);
add_filter('user_erasure_complete_email_headers', 'my_headers', 10, 5);

remove_filter('user_erasure_complete_email_subject', 'foo');

?>
-----
<?php

$foo = ['foo'];
$bar = ['bar'];

_excerpt_render_inner_blocks(['foo'], ['bar']);
_excerpt_render_inner_blocks($foo, $bar);
add_filter('user_erasure_fulfillment_email_subject', 'my_subject', 10, 3);
add_filter('user_erasure_fulfillment_email_headers', 'my_headers', 10, 5);

remove_filter('user_erasure_fulfillment_email_subject', 'foo');

?>
