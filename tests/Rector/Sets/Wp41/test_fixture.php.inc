<?php

$foo = new WP_Customize_Image_Control;

$foo->add_tab();
$foo->prepare_control();
$foo->print_tab_image();
$foo->remove_tab();

class My_Image_Control extends WP_Customize_Image_Control
{
    public function setup()
    {
        $this->add_tab('uploaded', 'Uploaded', [$this, 'tab']);
        $this->remove_tab('upload-new');
    }
}

echo 'foo';

?>
-----
<?php

$foo = new WP_Customize_Image_Control;

class My_Image_Control extends WP_Customize_Image_Control
{
    public function setup()
    {
    }
}

echo 'foo';

?>
