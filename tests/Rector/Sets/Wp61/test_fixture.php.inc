<?php

if (global_terms_enabled()) {
	echo 'test';
}

install_global_terms();

if (global_terms('foo')) {
	echo 'test';
}

foreach (_wp_multiple_block_styles(['foo']) as $bar) {
	echo 'test';
}

$test = sync_category_tag_slugs(['foo'], 'bar');

class My_Settings_Controller extends WP_REST_Settings_Controller
{
    public function schema($schema)
    {
        return $this->set_additional_properties_to_false($schema);
    }
}

?>
-----
<?php

if (__return_false()) {
	echo 'test';
}

if ('foo') {
	echo 'test';
}

foreach (['foo'] as $bar) {
	echo 'test';
}

$test = ['foo'];

class My_Settings_Controller extends WP_REST_Settings_Controller
{
    public function schema($schema)
    {
        return rest_default_additional_properties_to_false($schema);
    }
}

?>
