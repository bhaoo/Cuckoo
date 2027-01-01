<?php
// php tests/post-images.php
if (PHP_SAPI !== 'cli') exit;
define('__TYPECHO_ROOT_DIR__', dirname(__DIR__));
require __TYPECHO_ROOT_DIR__.'/functions.php';

$cases = [
    ['<img src="./a.jpg" />', '<img src="/media/a.jpg" loading="lazy" />'],
    ["<IMG SRC = './a.jpg'/>", "<IMG SRC = '/media/a.jpg' loading=\"lazy\"/>"],
    ['<img src="https://example.org/a.jpg">', '<img src="https://example.org/a.jpg" loading="lazy">'],
    ['<img src="./a" loading="eager">', '<img src="/media/a" loading="eager">'],
    ['<img data-src="./a" alt="loading > src=1">', '<img data-src="./a" alt="loading > src=1" loading="lazy">'],
    ['<img src="./a"><img src="/b">', '<img src="/media/a" loading="lazy"><img src="/b" loading="lazy">'],
    ['<script>const example = \'<img src="./a">\';</script>', '<script>const example = \'<img src="./a">\';</script>'],
    ['<img src="./a" />', '<img src="./a" loading="lazy" />', ''],
];
foreach ($cases as $i => $case) {
    $url = $case[2] ?? '/media/';
    $html = cuckooPostImages($case[0], $url);
    if ($html !== $case[1] || cuckooPostImages($html, $url) !== $html) {
        fwrite(STDERR, "Image case $i failed: $html\n");
        exit(1);
    }
}
echo count($cases)." image cases passed\n";
