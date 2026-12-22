<?php
// proxy.php

// The Google Drive File ID
$fileId = '1gkl4BjjD_-aqjSgeQCNjiMqsK87G6Y5J';

// URL to download the file content
$googleDriveUrl = "https://drive.google.com/uc?export=download&id=" . $fileId;

// Set headers to tell the browser this is a PDF
header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=document.pdf");

// Fetch and output the file directly to the browser
// This passes the data through without saving it on your server
readfile($googleDriveUrl);
?>