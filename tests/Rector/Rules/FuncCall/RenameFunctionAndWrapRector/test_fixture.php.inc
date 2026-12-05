<?php

echo comments_rss();
$link = comments_rss();
translate_with_context('Draft|post status', 'my-domain');
$callback = comments_rss(...);
other_function();

?>
-----
<?php

echo esc_url(get_post_comments_feed_link());
$link = esc_url(get_post_comments_feed_link());
before_last_bar(translate('Draft|post status', 'my-domain'));
$callback = comments_rss(...);
other_function();

?>
