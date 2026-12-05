<?php

$noncharacters = _wp_has_noncharacters_fallback('foo');
delete_users_add_js();

class My_Open_Elements extends WP_HTML_Open_Elements
{
    public function in_select(): bool
    {
        return $this->has_element_in_select_scope('option');
    }
}

?>
-----
<?php

$noncharacters = wp_has_noncharacters('foo');

class My_Open_Elements extends WP_HTML_Open_Elements
{
    public function in_select(): bool
    {
        return __return_false('option');
    }
}

?>
