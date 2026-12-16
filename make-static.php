<?php
/**
 * Builds a static copy of the portfolio for Netlify.
 * 1) Start the server:   php spark serve --port 8081      (leave it running)
 * 2) In a 2nd terminal:  php make-static.php
 * Result: a folder named "netlify-site" next to your project folder. Drag it to app.netlify.com/drop
 */
$base  = 'http://127.0.0.1:8081';
$root  = __DIR__;
$out   = dirname($root) . DIRECTORY_SEPARATOR . 'netlify-site';
$pages = ['' => 'index.html', 'about' => 'about/index.html', 'projects' => 'projects/index.html',
          'school' => 'school/index.html', 'developers' => 'developers/index.html', 'contact' => 'contact/index.html'];

function rrmdir(string $d): void { if (!is_dir($d)) return; foreach (scandir($d) as $f) { if ($f === '.' || $f === '..') continue; $p = "$d/$f"; is_dir($p) ? rrmdir($p) : unlink($p); } rmdir($d); }
function rcopy(string $s, string $d): void { @mkdir($d, 0777, true); foreach (scandir($s) as $f) { if ($f === '.' || $f === '..') continue; is_dir("$s/$f") ? rcopy("$s/$f", "$d/$f") : copy("$s/$f", "$d/$f"); } }

$ctx = stream_context_create(['http' => ['ignore_errors' => true, 'timeout' => 10]]);
$html = [];
foreach ($pages as $path => $file) {
    $h = @file_get_contents("$base/$path", false, $ctx);
    if ($h === false || ! str_contains($h, '</html>')) {
        fwrite(STDERR, "Cannot read $base/$path. Start the server first: php spark serve --port 8081\n");
        exit(1);
    }
    $h = preg_replace('#https?://(localhost|127\.0\.0\.1)(:\d+)?/#', '/', $h);
    $h = preg_replace('#<input[^>]*name="csrf_test_name"[^>]*>#', '', $h);
    $h = preg_replace('#<form action="[^"]*contact" method="post"#', '<form name="contact" method="POST" data-netlify="true"', $h);
    $html[$file] = $h;
}

rrmdir($out);
mkdir($out, 0777, true);
foreach ($html as $file => $h) {
    @mkdir(dirname("$out/$file"), 0777, true);
    file_put_contents("$out/$file", $h);
}
rcopy("$root/public/css", "$out/css");
rcopy("$root/public/img", "$out/img");
echo "Done! Drag this folder to https://app.netlify.com/drop :\n$out\n";
