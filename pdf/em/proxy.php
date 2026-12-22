<?php
// proxy.php

// The Google Drive File ID
$fileId = '13j6BZCEuEkw3_WvHBaI3D0FBtkwgTDwT';

// URL to download the file content
$googleDriveUrl = "https://drive.google.com/uc?export=download&id=" . $fileId;

// Set headers to tell the browser this is a PDF
header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=document.pdf");

// Fetch and output the file directly to the browser
// This passes the data through without saving it on your server
readfile($googleDriveUrl);
?>