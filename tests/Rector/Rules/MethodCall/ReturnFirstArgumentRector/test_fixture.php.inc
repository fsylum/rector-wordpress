<?php

$class = new WP_Query();
$foo = $class->get('foo');

class Plain_Get_Child extends WP_Query
{
    public function run()
    {
        $value = $this->get('foo');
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
        $value = $this->get('foo');
    }
}

?>
-----
<?php

$class = new WP_Query();
$foo = 'foo';

class Plain_Get_Child extends WP_Query
{
    public function run()
    {
        $value = 'foo';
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
        $value = $this->get('foo');
    }
}

?>
