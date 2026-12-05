<?php

$user = new WP_User(1);
$role = new WP_Role('editor', []);
$query = new WP_Query;

$user->has_cap(10);
$user->has_cap('8');
$user->has_cap('edit_posts');
$user->has_cap($level);
$role->has_cap(10);
$query->get('old_var');
$query->get('other_var');
$user->get('old_var');
$user->has_cap(...);

class Plain_Get_Child extends WP_Query
{
    public function run()
    {
        $this->get('old_var');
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
        $this->get('old_var');
    }
}

?>
-----
<?php

$user = new WP_User(1);
$role = new WP_Role('editor', []);
$query = new WP_Query;

$user->has_cap('level_10');
$user->has_cap('level_8');
$user->has_cap('edit_posts');
$user->has_cap($level);
$role->has_cap(10);
$query->get('new_var');
$query->get('other_var');
$user->get('old_var');
$user->has_cap(...);

class Plain_Get_Child extends WP_Query
{
    public function run()
    {
        $this->get('new_var');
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
        $this->get('old_var');
    }
}

?>
