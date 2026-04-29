<?php
// Check what nginx passes for internal redirect
$uri = $_SERVER["REQUEST_URI"] ?? "N/A";
$method = $_SERVER["REQUEST_METHOD"] ?? "N/A";
$script = $_SERVER["SCRIPT_FILENAME"] ?? "N/A";
$query = $_SERVER["QUERY_STRING"] ?? "N/A";

// Check if this is an internal redirect from try_files
$internal = $_SERVER["X_NGINX_INTERNAL"] ?? "not set";

header("Content-Type: text/plain");
echo "METHOD: $method\n";
echo "URI: $uri\n";
echo "SCRIPT: $script\n";
echo "QUERY: $query\n";
echo "Internal: $internal\n";
echo "Input: " . file_get_contents("php://input") . "\n";
print_r($_POST);
