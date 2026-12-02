<?php

$wpdb = new wpdb;
$other = new WP_Query;

$wpdb->escape('foo');
$other->escape('foo');
$wpdb->prepare('foo');

?>
-----
<?php

$wpdb = new wpdb;
$other = new WP_Query;

\esc_sql('foo');
$other->escape('foo');
$wpdb->prepare('foo');

?>
