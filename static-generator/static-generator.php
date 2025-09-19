<?php

function generateStaticPage($permalink, $htmlContent) {

    $sanitizedPermalink = preg_replace('/[^a-zA-Z0-9-_]/', '-', $permalink);
    $filePath = __DIR__ . "/static/{$sanitizedPermalink}/index.html";

    if (strlen($filePath) > 255) {
        throw new RuntimeException("File path exceeds maximum length: $filePath");
    }

    if (empty($htmlContent)) {
        throw new InvalidArgumentException("HTML content cannot be empty.");
    }

    $directoryPath = dirname($filePath);
    if (!is_dir($directoryPath)) {
        if (!mkdir($directoryPath, 0755, true) && !is_dir($directoryPath)) {
            throw new RuntimeException("Failed to create directory: $directoryPath");
        }
    }

    if (disk_free_space(__DIR__) < strlen($htmlContent)) {
        throw new RuntimeException("Insufficient disk space to generate static page.");
    }

    $file = fopen($filePath, 'c');
    if (!$file) {
        throw new RuntimeException("Failed to open file: $filePath");
    }

    if (flock($file, LOCK_EX)) {
        fwrite($file, $htmlContent);
        fflush($file);
        flock($file, LOCK_UN);
        fclose($file);

        // file_put_contents(__DIR__ . '/logs/static_generation.log', "Generated: $filePath\n", FILE_APPEND);
        echo "Generated static page: $filePath\n";
    } else {
        fclose($file);
        throw new RuntimeException("Failed to acquire file lock for: $filePath");
    }
}


// $tits = 'tis';
// $htmlContent = "
// <html>
//     <head><title>My " . $tits . "</title></head>
//     <body><h1>Welcome to my static page!</h1></body>
// </html>";
// generateStaticPage('my-page', $htmlContent);

/*

flow:

- code/template based cms for now
- make new page using blade template
- in the page editing page, add a button to generate static page
- when the button is clicked, the page is saved as a static page

for this i will need to:
    - create some code that will generate 