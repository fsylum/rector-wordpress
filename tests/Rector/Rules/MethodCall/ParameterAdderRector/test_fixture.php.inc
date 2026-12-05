<?php

$class = new WP_Query();
$class->get('foo');
$foo = $class->fill_query_vars(['bar']);

$bar = SimplePie::merge_items(['foo', 'bar']);
SimplePie::sort_items(new SimplePie(), new SimplePie());

class Plain_Get_Child extends WP_Query
{
    public function run()
    {
        $this->get('foo');
    }
}

class Overriding_Get_Child extends WP_Query
{
    public function get($query_var, $default_value = '')
    {
        return null;
    }

    public function run()
    {
        $this->get('foo');
    }
}

?>
-----
<?php

$class = new WP_Query();
$class->get('foo', 'bar', 10);
$foo = $class->fill_query_vars(['bar']);

$bar = SimplePie::merge_items(['foo', 'bar'], 5);
SimplePie::sort_items(new SimplePie(), new SimplePie());

class Plain_Get_Child extends WP_Query
{
    public function run()
    {
        $this->get('foo', 'bar', 10);
    }
}

class Overriding_Get_Child extends WP_Query
{
    public function get($query_var, $default_value = '')
    {
        return null;
    }

    public function run()
    {
        $this->get('foo');
    }
}

?>
