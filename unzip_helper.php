<?php
// Script temporal para extraer el paquete de despliegue
$zipFile = 'Sipede_Bacalar_Despliegue_Lite.zip';
$extractPath = './';

if (file_exists($zipFile)) {
    if (!class_exists('ZipArchive')) {
        die("Error Crítico: La clase 'ZipArchive' no está habilitada en este servidor. InfinityFree suele requerir subir archivos directo por FTP si esto falla.");
    }
    $zip = new ZipArchive;
    if ($zip->open($zipFile) === TRUE) {
        if($zip->extractTo($extractPath)) {
            echo "¡Éxito! El archivo se ha extraído correctamente.";
        } else {
            echo "Error: El servidor no tiene permisos para escribir los archivos extraídos.";
        }
        $zip->close();
    } else {
        echo "Error: No se pudo abrir el archivo ZIP (Código: " . $zip->open($zipFile) . ")";
    }
} else {
    echo "Error: El archivo $zipFile no se encuentra en el servidor.";
}
?>
