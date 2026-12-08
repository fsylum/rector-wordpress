<?php

addslashes_strings_only('foo');
wp_slash_strings_only(['foo']);
$count = wp_count_terms('category', ['hide_empty' => false]);

class My_Meta_Fields extends WP_REST_Post_Meta_Fields
{
    public function schema($schema)
    {
        return $this->default_additional_properties_to_false($schema);
    }
}

?>
-----
<?php

addslashes_strings_only('foo');
wp_slash_strings_only(['foo']);
$count = wp_count_terms(['taxonomy' => 'category', 'hide_empty' => false]);

class My_Meta_Fields extends WP_REST_Post_Meta_Fields
{
    public function schema($schema)
    {
        return rest_default_additional_properties_to_false($schema);
    }
}

?>
