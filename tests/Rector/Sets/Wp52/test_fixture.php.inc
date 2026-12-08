<?php

add_filter('login_headertitle', '__return_empty_string');

remove_filter('login_headertitle', 'foo');

?>
-----
<?php

add_filter('login_headertitle', '__return_empty_string');

remove_filter('login_headertitle', 'foo');

?>
