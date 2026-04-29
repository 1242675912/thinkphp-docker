<?php
header("Content-Type: text/plain");
echo "REQUEST_METHOD: " . ($_SERVER["REQUEST_METHOD"] ?? "N/A") . "\n";
echo "REQUEST_URI: " . ($_SERVER["REQUEST_URI"] ?? "N/A") . "\n";
echo "SCRIPT_NAME: " . ($_SERVER["SCRIPT_NAME"] ?? "N/A") . "\n";
echo "PHP_SELF: " . ($_SERVER["PHP_SELF"] ?? "N/A") . "\n";
echo "QUERY_STRING: " . ($_SERVER["QUERY_STRING"] ?? "N/A") . "\n";
echo "PATH_INFO: " . ($_SERVER["PATH_INFO"] ?? "N/A") . "\n";
echo "ORIG_PATH_INFO: " . ($_SERVER["ORIG_PATH_INFO"] ?? "N/A") . "\n";
echo "DOCUMENT_ROOT: " . ($_SERVER["DOCUMENT_ROOT"] ?? "N/A") . "\n";
echo "SCRIPT_FILENAME: " . ($_SERVER["SCRIPT_FILENAME"] ?? "N/A") . "\n";
echo "--- php://input ---\n";
echo file_get_contents("php://input") . "\n";
echo "--- _POST ---\n";
print_r($_POST);
