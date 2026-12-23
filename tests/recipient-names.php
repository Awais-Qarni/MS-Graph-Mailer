<?php
// Run with php tests/recipient-names.php. No WordPress bootstrap or HTTP calls.
if ('cli' !== PHP_SAPI) {
    exit;
}
define('ABSPATH', __DIR__ . '/');
require dirname(__DIR__) . '/includes/class-msgraph-sender.php';

function is_email($address)
{
    return filter_var($address, FILTER_VALIDATE_EMAIL);
}

$sender = new MSGraph_Sender();
$format = new ReflectionMethod($sender, 'format_recipients');
if (PHP_VERSION_ID < 80100) {
    $format->setAccessible(true);
}
$list = '"Jones, \"JJ\"" <jj@example.org>, Workers\' <team@example.org>, plain@example.org';
$expected = array(
    array('emailAddress' => array('address' => 'jj@example.org', 'name' => 'Jones, "JJ"')),
    array('emailAddress' => array('address' => 'team@example.org', 'name' => "Workers'")),
    array('emailAddress' => array('address' => 'plain@example.org')),
);
$actual = $format->invoke($sender, $list);
if ($expected !== $actual) {
    fwrite(STDERR, var_export($actual, true));
    exit(1);
}
echo "Recipient names passed\n";
