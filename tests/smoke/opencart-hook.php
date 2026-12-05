<?php
/**
 * Smoke: installed OpenCart 4.1 + KolaySMS extension, mocked HTTP, no real SMS.
 */
$_SERVER['HTTP_HOST'] = '127.0.0.1';
$_SERVER['REQUEST_URI'] = '/smoke-kolaysms.php';
$_SERVER['HTTPS'] = '';
$_SERVER['SERVER_PORT'] = '8098';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';

require __DIR__ . '/config.php';
require DIR_SYSTEM . 'startup.php';

$autoloader = new \Opencart\System\Engine\Autoloader();
$autoloader->register('Opencart\Catalog', DIR_APPLICATION);
$autoloader->register('Opencart\Extension', DIR_EXTENSION);
$autoloader->register('Opencart\System', DIR_SYSTEM);

$registry = new \Opencart\System\Engine\Registry();
$registry->set('autoloader', $autoloader);

$config = new \Opencart\System\Engine\Config();
$registry->set('config', $config);
$config->addPath(DIR_CONFIG);
$config->load('default');
$config->load('catalog');
$config->set('application', 'Catalog');
date_default_timezone_set($config->get('date_timezone') ?: 'UTC');
$config->set('config_store_id', 0);

$log = new \Opencart\System\Library\Log($config->get('error_filename'));
$registry->set('log', $log);

$event = new \Opencart\System\Engine\Event($registry);
$registry->set('event', $event);
$registry->set('factory', new \Opencart\System\Engine\Factory($registry));
$loader = new \Opencart\System\Engine\Loader($registry);
$registry->set('load', $loader);

$request = new \Opencart\System\Library\Request();
$registry->set('request', $request);
$response = new \Opencart\System\Library\Response();
$registry->set('response', $response);

$db = new \Opencart\System\Library\DB(
    $config->get('db_engine'),
    $config->get('db_hostname'),
    $config->get('db_username'),
    $config->get('db_password'),
    $config->get('db_database'),
    $config->get('db_port'),
    $config->get('db_ssl_key'),
    $config->get('db_ssl_cert'),
    $config->get('db_ssl_ca')
);
$registry->set('db', $db);

$registry->set('cache', new \Opencart\System\Library\Cache($config->get('cache_engine'), $config->get('cache_expire')));
$language = new \Opencart\System\Library\Language($config->get('language_code') ?: 'en-gb');
$registry->set('language', $language);
$language->addPath(DIR_LANGUAGE);

$registry->set('url', new \Opencart\System\Library\Url($config->get('site_url') ?: 'http://127.0.0.1:8098/'));

// Store settings into config (same idea as the startup/setting pre-action).
$query = $db->query("SELECT * FROM `" . DB_PREFIX . "setting` WHERE store_id = 0 OR store_id = '0'");
foreach ($query->rows as $row) {
    if (!empty($row['serialized'])) {
        $config->set($row['key'], json_decode($row['value'], true));
    } else {
        $config->set($row['key'], $row['value']);
    }
}

$registry->set('currency', new \Opencart\System\Library\Cart\Currency($registry));

$fails = 0;
function chk($l, $c, $d = '') {
    global $fails;
    echo ($c ? 'PASS ' : 'FAIL ') . $l . (($d && !$c) ? "  $d" : '') . "\n";
    if (!$c) {
        $fails++;
    }
}

chk('extension files present', is_file(DIR_EXTENSION . 'kolaysms/install.json'));
chk('library autoload present', is_file(DIR_EXTENSION . 'kolaysms/system/library/kolaysms/autoload.php'));

$has = $db->query("SELECT extension_id FROM `" . DB_PREFIX . "extension` WHERE `extension` = 'kolaysms' AND `code` = 'kolaysms'");
if (!$has->num_rows) {
    $db->query("INSERT INTO `" . DB_PREFIX . "extension` SET `extension` = 'kolaysms', `type` = 'module', `code` = 'kolaysms'");
}
$autoloader->register('Opencart\Catalog\Model\Extension\Kolaysms', DIR_EXTENSION . 'kolaysms/catalog/model/');
$autoloader->register('Opencart\Catalog\Controller\Extension\Kolaysms', DIR_EXTENSION . 'kolaysms/catalog/controller/');

$loader->model('extension/kolaysms/module/kolaysms');
$db->query("CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "kolaysms_log` (
    `log_id` INT(11) NOT NULL AUTO_INCREMENT,
    `phone` VARCHAR(32) NOT NULL DEFAULT '',
    `status` VARCHAR(16) NOT NULL DEFAULT '',
    `context` VARCHAR(64) NOT NULL DEFAULT '',
    `message` TEXT,
    `message_id` VARCHAR(64) NOT NULL DEFAULT '',
    `error` TEXT,
    `date_added` DATETIME NOT NULL,
    PRIMARY KEY (`log_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$templates = json_encode([2 => 'Hello {firstname}, your order #{order_id} is now {status}. Total {total}.']);
$db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE `code` = 'module_kolaysms'");
$settings = [
    'module_kolaysms_status' => '1',
    'module_kolaysms_token' => 'OC-SMOKE-TOKEN',
    'module_kolaysms_ascii_mode' => '1',
    'module_kolaysms_admin_phone' => '0532 999 88 77',
    'module_kolaysms_admin_new_order' => '1',
    'module_kolaysms_admin_template' => 'New order #{order_id} from {firstname} {lastname}',
    'module_kolaysms_log_enabled' => '1',
    'module_kolaysms_status_templates' => $templates,
];
foreach ($settings as $key => $value) {
    $db->query("INSERT INTO `" . DB_PREFIX . "setting` SET store_id = 0, `code` = 'module_kolaysms', `key` = '" . $db->escape($key) . "', `value` = '" . $db->escape($value) . "', serialized = 0");
    $config->set($key, $value);
}

$db->query("INSERT INTO `" . DB_PREFIX . "order` SET
    invoice_prefix = 'INV', store_id = 0, store_name = 'Smoke Shop', store_url = 'http://127.0.0.1:8098/',
    customer_id = 0, customer_group_id = 1, firstname = 'Ayşe', lastname = 'Yılmaz',
    email = 'ayse@example.test', telephone = '0532 123 45 67',
    payment_firstname = 'Ayşe', payment_lastname = 'Yılmaz', payment_address_1 = 'x', payment_city = 'Istanbul', payment_country = 'Turkey', payment_method = '{}',
    shipping_firstname = 'Ayşe', shipping_lastname = 'Yılmaz', shipping_address_1 = 'x', shipping_city = 'Istanbul', shipping_country = 'Turkey', shipping_method = '{}',
    comment = '', total = 150.0000, order_status_id = 2, language_id = 1, language_code = 'en-gb',
    currency_id = 2, currency_code = 'USD', currency_value = 1.00000000, ip = '127.0.0.1',
    date_added = NOW(), date_modified = NOW()");
$order_id = (int) $db->getLastId();
chk('order inserted', $order_id > 0);

require_once DIR_EXTENSION . 'kolaysms/system/library/kolaysms/autoload.php';
require_once '/workspace/kolaysms-opencart/tests/FakeTransport.php';

$transport = new \KolaySms\Tests\FakeTransport(new \KolaySms\Http\TransportResponse(200, 'ID:oc-smoke-1'));
$GLOBALS['kolaysms_test_transport'] = $transport;
$db->query("TRUNCATE TABLE `" . DB_PREFIX . "kolaysms_log`");

$registry->get('model_extension_kolaysms_module_kolaysms')->handleHistory($order_id, 2, '');

chk('two SMS posted (customer + admin)', 2 === count($transport->calls), json_encode($transport->calls));
$phones = array_map(static function ($c) {
    return $c['fields']['numara'] ?? '';
}, $transport->calls);
$messages = array_map(static function ($c) {
    return $c['fields']['mesaj'] ?? '';
}, $transport->calls);
chk('customer phone normalised', in_array('905321234567', $phones, true));
chk('admin phone normalised', in_array('905329998877', $phones, true));
$joined = implode("\n", $messages);
chk('templates rendered (no leftover placeholders)', false === strpos($joined, '{firstname}') && false !== strpos($joined, 'Ayse') || false !== strpos($joined, 'Ayşe'));
// ASCII on: Ayşe may become Ayse if ş is transliterated... ş→s, so Ayşe → Ayse? ş and Ş. "Ayşe" has ş → "Ayse"
chk('ascii mode transliterated Turkish letters', 1 !== preg_match('/[çğıöşüÇĞİÖŞÜ]/u', $joined));
chk('token posted to mock only', 'OC-SMOKE-TOKEN' === ($transport->calls[0]['fields']['token'] ?? ''));

$logs = $db->query("SELECT * FROM `" . DB_PREFIX . "kolaysms_log` ORDER BY log_id ASC");
chk('two log rows', isset($logs->rows) && 2 === count($logs->rows));
$ids = array_column($logs->rows, 'message_id');
chk('log stores ID: message id', in_array('oc-smoke-1', $ids, true));
$dump = json_encode($logs->rows);
chk('token not stored in log', false === strpos($dump, 'OC-SMOKE-TOKEN'));

echo $fails ? "OC SMOKE FAILS $fails\n" : "OC SMOKE ALL PASS\n";
exit($fails ? 1 : 0);
