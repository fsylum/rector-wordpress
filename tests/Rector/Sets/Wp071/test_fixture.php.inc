<?php

convert_chars('foo', 'bar');
comments_link('foo');

?>
-----
<?php

convert_chars('foo');
comments_link('foo');

?>
