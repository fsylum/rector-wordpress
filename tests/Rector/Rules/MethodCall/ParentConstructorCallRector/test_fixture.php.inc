<?php

class Modern_Widget extends WP_Widget
{
    public function __construct()
    {
        $this->WP_Widget('modern', 'Modern Widget', ['description' => 'foo']);
    }
}

class Old_Widget extends WP_Widget
{
    public function Old_Widget()
    {
        parent::WP_Widget('old', 'Old Widget');
    }
}

class Not_A_Widget
{
    public function __construct()
    {
        $this->WP_Widget('foo', 'bar');
    }
}

class My_Text_Widget extends WP_Widget_Text
{
    public function __construct()
    {
        $this->WP_Widget('my_text', 'My Text');
    }
}

$widget = new WP_Widget('outside', 'Outside');
$widget->WP_Widget('outside', 'Outside');

?>
-----
<?php

class Modern_Widget extends WP_Widget
{
    public function __construct()
    {
        parent::__construct('modern', 'Modern Widget', ['description' => 'foo']);
    }
}

class Old_Widget extends WP_Widget
{
    public function Old_Widget()
    {
        parent::__construct('old', 'Old Widget');
    }
}

class Not_A_Widget
{
    public function __construct()
    {
        $this->WP_Widget('foo', 'bar');
    }
}

class My_Text_Widget extends WP_Widget_Text
{
    public function __construct()
    {
        WP_Widget::__construct('my_text', 'My Text');
    }
}

$widget = new WP_Widget('outside', 'Outside');
$widget->WP_Widget('outside', 'Outside');

?>
