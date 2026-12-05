<?php

$cats = get_terms('category');
$tags = get_terms(['post_tag', 'genre'], ['hide_empty' => false]);
$empty = get_terms('category', []);

$modern = get_terms(['taxonomy' => 'category', 'hide_empty' => false]);
$none = get_terms();
$variableArgs = get_terms('category', $args);
$queryString = get_terms('category', 'hide_empty=0');
$variableTaxonomy = get_terms($taxonomy, ['hide_empty' => false]);
$duplicate = get_terms('category', ['taxonomy' => 'post_tag']);
$named = get_terms(args: 'category');
$unpacked = get_terms(...$parts);
$callback = get_terms(...);

?>
-----
<?php

$cats = get_terms(['taxonomy' => 'category']);
$tags = get_terms(['taxonomy' => ['post_tag', 'genre'], 'hide_empty' => false]);
$empty = get_terms(['taxonomy' => 'category']);

$modern = get_terms(['taxonomy' => 'category', 'hide_empty' => false]);
$none = get_terms();
$variableArgs = get_terms('category', $args);
$queryString = get_terms('category', 'hide_empty=0');
$variableTaxonomy = get_terms($taxonomy, ['hide_empty' => false]);
$duplicate = get_terms('category', ['taxonomy' => 'post_tag']);
$named = get_terms(args: 'category');
$unpacked = get_terms(...$parts);
$callback = get_terms(...);

?>
