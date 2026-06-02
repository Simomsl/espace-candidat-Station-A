<?php

$folder = __DIR__ . '/resources/views';

$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($folder));

foreach ($rii as $file) {

    if ($file->isDir()) {
        continue;
    }

    if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') {
        continue;
    }

    $content = file_get_contents($file);

    // replace plain text between tags
    $content = preg_replace_callback(
        '/>([^<>{}@]+)</',
        function ($matches) {

            $text = trim($matches[1]);

            if (empty($text)) {
                return $matches[0];
            }

            // ignore blade expressions
            if (str_contains($text, '__(')) {
                return $matches[0];
            }

            return '>{{ __(\'' . addslashes($text) . '\') }}<';
        },
        $content
    );

    file_put_contents($file, $content);

    echo "Updated: " . $file . PHP_EOL;
}

echo "Done!";