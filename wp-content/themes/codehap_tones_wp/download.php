<?php
if (!isset($_GET['link'])) {
    die("No file specified.");
}

// Step 1: Raw link
echo "<p>Raw link: " . htmlspecialchars($_GET['link']) . "</p>";

// Step 2: Decode
$file = urldecode($_GET['link']);
echo "<p>Decoded link: " . htmlspecialchars($file) . "</p>";

// Step 3: Parse path
$path = parse_url($file, PHP_URL_PATH);
echo "<p>Parsed path: " . htmlspecialchars($path) . "</p>";

// Step 4: Build server file path
$filepath = $_SERVER['DOCUMENT_ROOT'] . $path;
echo "<p>Final filepath: " . htmlspecialchars($filepath) . "</p>";

// Step 5: Check existence
if (!file_exists($filepath)) {
    echo "<p style='color:red;'>File does NOT exist at: " . htmlspecialchars($filepath) . "</p>";
    exit;
} else {
    echo "<p style='color:green;'>File exists, proceeding to download...</p>";
}

// Step 6: Serve file
$filename = basename($filepath);

header('Content-Description: File Transfer');
header('Content-Type: audio/mpeg');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filepath));

readfile($filepath);
exit;
?>
