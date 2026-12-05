<?php

$json = json_encode($data);
$pretty = json_encode($data, JSON_PRETTY_PRINT);
$host = parse_url($url, PHP_URL_HOST);
$parts = parse_url($url);
unlink($file);
unlink($file, $context);

?>
-----
<?php

$json = wp_json_encode($data);
$pretty = wp_json_encode($data, JSON_PRETTY_PRINT);
$host = wp_parse_url($url, PHP_URL_HOST);
$parts = wp_parse_url($url);
wp_delete_file($file);
unlink($file, $context);

?>
