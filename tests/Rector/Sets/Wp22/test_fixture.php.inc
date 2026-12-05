<?php

echo get_bloginfo('siteurl');
echo get_bloginfo('home', 'display');
bloginfo('siteurl');
bloginfo('home');
echo get_bloginfo('url');
echo get_bloginfo('text_direction');
echo comments_rss();

?>
-----
<?php

echo get_bloginfo('url');
echo get_bloginfo('url', 'display');
bloginfo('url');
bloginfo('url');
echo get_bloginfo('url');
echo get_bloginfo('text_direction');
echo esc_url(get_post_comments_feed_link());

?>
