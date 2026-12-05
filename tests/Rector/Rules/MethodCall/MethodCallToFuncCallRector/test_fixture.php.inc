<?php

$wpdb = new wpdb;
$other = new WP_Query;

$wpdb->escape('foo');
$other->escape('foo');
$wpdb->prepare('foo');

class Plain_Escape_Child extends wpdb
{
    public function run()
    {
        $this->escape('foo');
    }
}

class Overriding_Escape_Child extends wpdb
{
    public function escape($data)
    {
        return null;
    }

    public function run()
    {
        $this->escape('foo');
    }
}

?>
-----
<?php

$wpdb = new wpdb;
$other = new WP_Query;

esc_sql('foo');
$other->escape('foo');
$wpdb->prepare('foo');

class Plain_Escape_Child extends wpdb
{
    public function run()
    {
        esc_sql('foo');
    }
}

class Overriding_Escape_Child extends wpdb
{
    public function escape($data)
    {
        return null;
    }

    public function run()
    {
        $this->escape('foo');
    }
}

?>
