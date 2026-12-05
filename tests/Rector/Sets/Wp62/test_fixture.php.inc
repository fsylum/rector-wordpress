<?php

WP_Theme_JSON_Resolver::theme_has_support();

$response = Requests::get('https://example.com');

if ($response instanceof Requests_Response) {
    $transport = new Requests_Transport_cURL();
}

try {
    $response->throw_for_status();
} catch (Requests_Exception_HTTP_404 $e) {
}

?>
-----
<?php

\wp_theme_has_theme_json();

$response = Requests::get('https://example.com');

if ($response instanceof \WpOrg\Requests\Response) {
    $transport = new \WpOrg\Requests\Transport\Curl();
}

try {
    $response->throw_for_status();
} catch (\WpOrg\Requests\Exception\Http\Status404 $e) {
}

?>
