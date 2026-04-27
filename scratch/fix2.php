<?php
$dir = "z:/LovablePHP-Desarrollo";
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

foreach ($iterator as $file) {
    if ($file->isFile()) {
        $ext = $file->getExtension();
        if ($ext === 'php') {
            $path = $file->getPathname();
            // Skip scratch folder and git
            if (strpos($path, 'scratch') !== false || strpos($path, '.git') !== false) {
                continue;
            }

            $content = file_get_contents($path);
            $new_content = $content;

            // Fix the broken string concatenation
            // Original broken: "" . $_SESSION['PROJECT_DIR'] . ""/
            $new_content = str_replace('"" . $_SESSION[\'PROJECT_DIR\'] . ""', '$_SESSION[\'PROJECT_DIR\'] . "', $new_content);
            $new_content = str_replace('\'\' . $_SESSION[\'PROJECT_DIR\'] . \'\'', '$_SESSION[\'PROJECT_DIR\'] . \'', $new_content);

            if ($content !== $new_content) {
                file_put_contents($path, $new_content);
                echo "Fixed: $path\n";
            }
        }
    }
}
?>
