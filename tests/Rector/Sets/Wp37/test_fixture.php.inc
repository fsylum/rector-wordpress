<?php

echo 'foo';
$term = _search_terms_tidy($term);
$transport = new WP_HTTP_Fsockopen();
the_attachment_links();

?>
-----
<?php

echo 'foo';
$term = trim($term, "\"'\n\r ");
$transport = new \WP_Http_Streams();

?>
