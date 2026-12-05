<?php

$foo = 'foo';
$media = true;

the_editor($foo, 'bar', 'baz', false);
the_editor($foo, 'bar', 'baz', $media);

the_editor($content);
the_editor($content, 'body');
the_editor($content, 'body', 'title');

?>
-----
<?php

$foo = 'foo';
$media = true;

wp_editor($foo, 'bar', ['media_buttons' => false]);
wp_editor($foo, 'bar', ['media_buttons' => $media]);

wp_editor($content, 'content');
wp_editor($content, 'body');
wp_editor($content, 'body');

?>
