<?php

trackback_rdf('foo');
wp_login('foo', 'bar', 'baz');
xfn_check('foo', 'bar', 'baz');

documentation_link();

comments_rss_link('foo');
gzip_compression();
comments_rss_link();
wp_clearcookie();
$foo = wp_get_cookie_login();

?>
-----
<?php

trackback_rdf();
wp_login('foo', 'bar');
xfn_check('foo', 'bar');

post_comments_feed_link('foo');
gzip_compression();
post_comments_feed_link('Comments RSS');
wp_clear_auth_cookie();
$foo = wp_get_cookie_login();

?>
