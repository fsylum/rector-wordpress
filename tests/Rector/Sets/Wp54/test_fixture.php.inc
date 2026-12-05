<?php

wp_get_user_request_data(1);

class My_Reader extends POMO_FileReader
{
    public function __construct($filename)
    {
        $this->POMO_FileReader($filename);
    }
}

class My_Cached_Reader extends POMO_CachedIntFileReader
{
    public function __construct($filename)
    {
        parent::POMO_StringReader('');
    }
}

class My_Entry extends Translation_Entry
{
    public function __construct($args = [])
    {
        parent::Translation_Entry($args);
    }
}

?>
-----
<?php

wp_get_user_request(1);

class My_Reader extends POMO_FileReader
{
    public function __construct($filename)
    {
        parent::__construct($filename);
    }
}

class My_Cached_Reader extends POMO_CachedIntFileReader
{
    public function __construct($filename)
    {
        POMO_StringReader::__construct('');
    }
}

class My_Entry extends Translation_Entry
{
    public function __construct($args = [])
    {
        parent::__construct($args);
    }
}

?>
