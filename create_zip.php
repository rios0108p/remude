<?php
$source = __DIR__;
$destination = dirname(__DIR__) . '/Remude_Bacalar_Deploy.zip';

$zip = new ZipArchive();
if ($zip->open($destination, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($source),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $name => $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen($source) + 1);

            // Skip some files
            if (strpos($relativePath, '.git') !== false) continue;
            if (strpos($relativePath, 'database_infinityfree.sql') !== false) continue;
            if (strpos($relativePath, 'Sipede_Bacalar_Despliegue_Lite.zip') !== false) continue;

            $zip->addFile($filePath, $relativePath);
        }
    }
    $zip->close();
    echo "ZIP creado con exito en: " . $destination;
} else {
    echo "Fallo al crear el ZIP.";
}
?>
