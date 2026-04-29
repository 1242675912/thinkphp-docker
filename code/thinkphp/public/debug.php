<?php
echo "METHOD: " . $_SERVER["REQUEST_METHOD"] . "\n";
echo "URI: " . $_SERVER["REQUEST_URI"] . "\n";
echo "SCRIPT_FILENAME: " . $_SERVER["SCRIPT_FILENAME"] . "\n";
echo "CONTENT_TYPE: " . ($_SERVER["CONTENT_TYPE"] ?? "none") . "\n";
echo "CONTENT_LENGTH: " . ($_SERVER["CONTENT_LENGTH"] ?? "none") . "\n";
echo "QUERY_STRING: " . ($_SERVER["QUERY_STRING"] ?? "none") . "\n";
echo "POST_DATA: " . file_get_contents("php://input") . "\n";
