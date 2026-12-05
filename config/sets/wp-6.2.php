<?php

use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Rector\Transform\Rector\StaticCall\StaticCallToFuncCallRector;
use Rector\Transform\ValueObject\StaticCallToFuncCall;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'Requests_Auth'                              => 'WpOrg\Requests\Auth',
        'Requests_Auth_Basic'                        => 'WpOrg\Requests\Auth\Basic',
        'Requests_Cookie'                            => 'WpOrg\Requests\Cookie',
        'Requests_Cookie_Jar'                        => 'WpOrg\Requests\Cookie\Jar',
        'Requests_Exception'                         => 'WpOrg\Requests\Exception',
        'Requests_Exception_HTTP'                    => 'WpOrg\Requests\Exception\Http',
        'Requests_Exception_HTTP_304'                => 'WpOrg\Requests\Exception\Http\Status304',
        'Requests_Exception_HTTP_305'                => 'WpOrg\Requests\Exception\Http\Status305',
        'Requests_Exception_HTTP_306'                => 'WpOrg\Requests\Exception\Http\Status306',
        'Requests_Exception_HTTP_400'                => 'WpOrg\Requests\Exception\Http\Status400',
        'Requests_Exception_HTTP_401'                => 'WpOrg\Requests\Exception\Http\Status401',
        'Requests_Exception_HTTP_402'                => 'WpOrg\Requests\Exception\Http\Status402',
        'Requests_Exception_HTTP_403'                => 'WpOrg\Requests\Exception\Http\Status403',
        'Requests_Exception_HTTP_404'                => 'WpOrg\Requests\Exception\Http\Status404',
        'Requests_Exception_HTTP_405'                => 'WpOrg\Requests\Exception\Http\Status405',
        'Requests_Exception_HTTP_406'                => 'WpOrg\Requests\Exception\Http\Status406',
        'Requests_Exception_HTTP_407'                => 'WpOrg\Requests\Exception\Http\Status407',
        'Requests_Exception_HTTP_408'                => 'WpOrg\Requests\Exception\Http\Status408',
        'Requests_Exception_HTTP_409'                => 'WpOrg\Requests\Exception\Http\Status409',
        'Requests_Exception_HTTP_410'                => 'WpOrg\Requests\Exception\Http\Status410',
        'Requests_Exception_HTTP_411'                => 'WpOrg\Requests\Exception\Http\Status411',
        'Requests_Exception_HTTP_412'                => 'WpOrg\Requests\Exception\Http\Status412',
        'Requests_Exception_HTTP_413'                => 'WpOrg\Requests\Exception\Http\Status413',
        'Requests_Exception_HTTP_414'                => 'WpOrg\Requests\Exception\Http\Status414',
        'Requests_Exception_HTTP_415'                => 'WpOrg\Requests\Exception\Http\Status415',
        'Requests_Exception_HTTP_416'                => 'WpOrg\Requests\Exception\Http\Status416',
        'Requests_Exception_HTTP_417'                => 'WpOrg\Requests\Exception\Http\Status417',
        'Requests_Exception_HTTP_418'                => 'WpOrg\Requests\Exception\Http\Status418',
        'Requests_Exception_HTTP_428'                => 'WpOrg\Requests\Exception\Http\Status428',
        'Requests_Exception_HTTP_429'                => 'WpOrg\Requests\Exception\Http\Status429',
        'Requests_Exception_HTTP_431'                => 'WpOrg\Requests\Exception\Http\Status431',
        'Requests_Exception_HTTP_500'                => 'WpOrg\Requests\Exception\Http\Status500',
        'Requests_Exception_HTTP_501'                => 'WpOrg\Requests\Exception\Http\Status501',
        'Requests_Exception_HTTP_502'                => 'WpOrg\Requests\Exception\Http\Status502',
        'Requests_Exception_HTTP_503'                => 'WpOrg\Requests\Exception\Http\Status503',
        'Requests_Exception_HTTP_504'                => 'WpOrg\Requests\Exception\Http\Status504',
        'Requests_Exception_HTTP_505'                => 'WpOrg\Requests\Exception\Http\Status505',
        'Requests_Exception_HTTP_511'                => 'WpOrg\Requests\Exception\Http\Status511',
        'Requests_Exception_HTTP_Unknown'            => 'WpOrg\Requests\Exception\Http\StatusUnknown',
        'Requests_Exception_Transport'               => 'WpOrg\Requests\Exception\Transport',
        'Requests_Exception_Transport_cURL'          => 'WpOrg\Requests\Exception\Transport\Curl',
        'Requests_Hooker'                            => 'WpOrg\Requests\HookManager',
        'Requests_Hooks'                             => 'WpOrg\Requests\Hooks',
        'Requests_IDNAEncoder'                       => 'WpOrg\Requests\IdnaEncoder',
        'Requests_IPv6'                              => 'WpOrg\Requests\Ipv6',
        'Requests_IRI'                               => 'WpOrg\Requests\Iri',
        'Requests_Proxy'                             => 'WpOrg\Requests\Proxy',
        'Requests_Proxy_HTTP'                        => 'WpOrg\Requests\Proxy\Http',
        'Requests_Response'                          => 'WpOrg\Requests\Response',
        'Requests_Response_Headers'                  => 'WpOrg\Requests\Response\Headers',
        'Requests_Session'                           => 'WpOrg\Requests\Session',
        'Requests_SSL'                               => 'WpOrg\Requests\Ssl',
        'Requests_Transport'                         => 'WpOrg\Requests\Transport',
        'Requests_Transport_cURL'                    => 'WpOrg\Requests\Transport\Curl',
        'Requests_Transport_fsockopen'               => 'WpOrg\Requests\Transport\Fsockopen',
        'Requests_Utility_CaseInsensitiveDictionary' => 'WpOrg\Requests\Utility\CaseInsensitiveDictionary',
        'Requests_Utility_FilteredIterator'          => 'WpOrg\Requests\Utility\FilteredIterator',
    ]);

    $rectorConfig->ruleWithConfiguration(StaticCallToFuncCallRector::class, [
        new StaticCallToFuncCall('WP_Theme_JSON_Resolver', 'theme_has_support', 'wp_theme_has_theme_json'),
    ]);

    /*
     * TODO: these are not handled currently
     *
     * CLASSES
     * - Requests (its autoloader() and register_autoloader() are not on WpOrg\Requests\Requests)
     *
     * FUNCTIONS
     * - _resolve_home_block_template
     * - get_page_by_title
     *
     * METHODS
     * - WP_Media_List_Table::column_desc
     */
};
