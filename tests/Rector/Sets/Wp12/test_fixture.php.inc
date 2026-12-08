<?php

permalink_link();

wp_create_thumbnail('foo', 1, 'bar');

?>
-----
<?php

the_permalink();

wp_create_thumbnail('foo', 1);

?>
