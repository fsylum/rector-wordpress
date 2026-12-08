<?php

add_action( 'setted_transient', 'foo', 'bar', 10 );
add_action( 'setted_site_transient', 'foo', 'bar', 10 );

remove_action('setted_transient', 'foo');
has_action('setted_site_transient', 'foo');

?>
-----
<?php

add_action( 'set_transient', 'foo', 'bar', 10 );
add_action( 'set_site_transient', 'foo', 'bar', 10 );

remove_action('set_transient', 'foo');
has_action('set_site_transient', 'foo');

?>
