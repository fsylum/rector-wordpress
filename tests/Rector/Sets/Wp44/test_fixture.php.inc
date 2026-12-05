<?php

get_site_option('foo', 'bar', 'baz');

get_wp_title_rss('foo');
wp_title_rss('foo');

force_ssl_login();

$foo = post_permalink();

$bar = new WP_Widget_Recent_Comments;

$bar->flush_widget_cache();

class My_Http extends WP_Http
{
    public function host($url)
    {
        $parts = self::parse_url($url);

        return $parts['host'];
    }
}

class My_Setting extends WP_Customize_Setting
{
    public function save_plain()
    {
        $this->_update_option();
        $this->_update_theme_mod();
    }
}

class My_Saving_Setting extends WP_Customize_Setting
{
    protected function _update_option()
    {
        update_option('my_setting', $this->post_value());
    }

    public function save()
    {
        $this->_update_option();
    }
}

?>
-----
<?php

get_site_option('foo', 'bar');

get_wp_title_rss();
wp_title_rss();

force_ssl_admin();

$foo = get_permalink();

$bar = new WP_Widget_Recent_Comments;

class My_Http extends WP_Http
{
    public function host($url)
    {
        $parts = \wp_parse_url($url);

        return $parts['host'];
    }
}

class My_Setting extends WP_Customize_Setting
{
    public function save_plain()
    {
    }
}

class My_Saving_Setting extends WP_Customize_Setting
{
    protected function _update_option()
    {
        update_option('my_setting', $this->post_value());
    }

    public function save()
    {
        $this->_update_option();
    }
}

?>
