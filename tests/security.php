<?php
require __DIR__ . '/../common.php';
function check($condition, $message) {
    if (!$condition) { fwrite(STDERR, $message . PHP_EOL); exit(1); }
}
$token = $_SESSION['csrf'];
check(strlen($token) === 64, 'Expected a random session token');
check(valid_csrf_token($token), 'Valid token rejected');
foreach ([null, [], 123, '', str_repeat('0', 64)] as $bad) {
    check(!valid_csrf_token($bad), 'Invalid token accepted');
}
foreach (['create.php', 'read.php', 'update.php', 'update-single.php', 'delete.php'] as $name) {
    $source = file_get_contents(__DIR__ . '/../public/' . $name);
    check(strpos($source, 'database_failure();') !== false, 'Missing generic error handler: ' . $name);
    check(strpos($source, '$error->getMessage()') === false, 'Raw database error in ' . $name);
}
echo "Security checks passed" . PHP_EOL;
