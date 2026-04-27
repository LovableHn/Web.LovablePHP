<?php
$dir = "z:/LovablePHP-Desarrollo";
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

foreach ($iterator as $file) {
    if ($file->isFile()) {
        $ext = $file->getExtension();
        if (in_array($ext, ['php', 'js'])) {
            $path = $file->getPathname();
            // Skip scratch folder and git
            if (strpos($path, 'scratch') !== false || strpos($path, '.git') !== false) {
                continue;
            }

            $content = file_get_contents($path);
            $new_content = $content;

            if ($ext === 'php') {
                $new_content = str_replace(
                    '"LovablePHP-Desarrollo', 
                    '" . $_SESSION[\'PROJECT_DIR\'] . "', 
                    $new_content
                );
                
                $new_content = str_replace(
                    "'LovablePHP-Desarrollo", 
                    "' . \$_SESSION['PROJECT_DIR'] . '", 
                    $new_content
                );
                
                $new_content = str_replace(
                    '?>LovablePHP-Desarrollo', 
                    '><?php echo $_SESSION[\'PROJECT_DIR\']; ?>', 
                    $new_content
                );
                
                $new_content = str_replace(
                    '/LovablePHP-Desarrollo/', 
                    '/" . $_SESSION[\'PROJECT_DIR\'] . "/', 
                    $new_content
                ); 
            } else if ($ext === 'js') {
                $new_content = str_replace('${devPrefix}LovablePHP-Desarrollo', '${devPrefix}${window.PROJECT_DIR}', $new_content);
                $new_content = str_replace('${isDev}LovablePHP-Desarrollo', '${isDev}${window.PROJECT_DIR}', $new_content);
                $new_content = str_replace('"LovablePHP-Desarrollo"', 'window.PROJECT_DIR', $new_content);
                $new_content = str_replace('"/LovablePHP-Desarrollo/"', '`/${window.PROJECT_DIR}/`', $new_content);
            }

            if ($content !== $new_content) {
                file_put_contents($path, $new_content);
                echo "Updated: $path\n";
            }
        }
    }
}
?>
