<?php
// Clear PHP opcache
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "✅ OPcache cleared<br>";
}

// Redirect back with cache-busting parameter
$redirect_url = 'upload_docs.php?' . http_build_query($_GET) . '&_=' . time();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Location: $redirect_url");
exit;
?>
