<?php
session_start();

$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
$code = '';
for ($i = 0; $i < 5; $i++) {
    $code .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION['captcha_v2'] = $code;

if (extension_loaded('gd') && function_exists('imagecreatetruecolor')) {
    $w = 140;
    $h = 44;
    $img = imagecreatetruecolor($w, $h);
    $bg = imagecolorallocate($img, 241, 245, 249);
    $fg = imagecolorallocate($img, 15, 23, 42);
    $noise = imagecolorallocate($img, 148, 163, 184);

    imagefilledrectangle($img, 0, 0, $w, $h, $bg);
    for ($i = 0; $i < 6; $i++) {
        imageline($img, random_int(0, $w), random_int(0, $h), random_int(0, $w), random_int(0, $h), $noise);
    }
    for ($i = 0; $i < strlen($code); $i++) {
        imagestring($img, 5, 16 + ($i * 22), random_int(8, 18), $code[$i], $fg);
    }

    header('Content-Type: image/png');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    imagepng($img);
    imagedestroy($img);
} else {
    header('Content-Type: image/svg+xml');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="140" height="44">';
    echo '<rect width="140" height="44" fill="#f1f5f9"/>';
    for ($i = 0; $i < 5; $i++) {
        echo '<line x1="' . random_int(0, 140) . '" y1="' . random_int(0, 44) . '" x2="' . random_int(0, 140) . '" y2="' . random_int(0, 44) . '" stroke="#94a3b8"/>';
    }
    echo '<text x="18" y="30" font-family="monospace" font-size="22" font-weight="bold" letter-spacing="4" fill="#0f172a">' . htmlspecialchars($code) . '</text>';
    echo '</svg>';
}
?>
