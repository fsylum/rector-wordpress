<?php

$class = new WP_Query();
$class->get('foo');
$foo = $class->fill_query_vars(['bar']);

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
$foo = $class->fill_query_vars(['bar']);

class Plain_Get_Child extends WP_Query
{
    public function run()
    {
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
