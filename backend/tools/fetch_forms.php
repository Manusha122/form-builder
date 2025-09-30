<?php
$opts = ['http' => ['method' => 'GET', 'ignore_errors' => true]];
$context = stream_context_create($opts);
$url = 'http://127.0.0.1:8000/forms';
$res = @file_get_contents($url, false, $context);
echo "---HEADERS---\n";
if (isset($http_response_header) && is_array($http_response_header)) {
    echo implode("\n", $http_response_header) . "\n";
}
echo "---BODY---\n";
echo $res;
