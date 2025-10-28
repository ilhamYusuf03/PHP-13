<?php
/**
 * sort_names.php
 *
 * Cara pakai (CLI):
 *   php sort_names.php input.txt output.txt
 *
 * Jika argumen tidak diberikan, default:
 *   input:  input.txt
 *   output: output.txt
 */

$inputFile  = $argv[1] ?? 'input.txt';
$outputFile = $argv[2] ?? 'output.txt';

if (!file_exists($inputFile)) {
    fwrite(STDERR, "Error: File input tidak ditemukan: {$inputFile}\n");
    exit(1);
}

$content = file($inputFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$names = array_values(array_filter(array_map('trim', $content), fn($v) => $v !== ''));

if (count($names) === 0) {
    fwrite(STDOUT, "Warning: Tidak ada nama di file input.\n");
    file_put_contents($outputFile, "");
    exit(0);
}

usort($names, function($a, $b) {
    $cmp = strcasecmp($a, $b);
    return $cmp === 0 ? strcmp($a, $b) : $cmp;
});

$out = implode(PHP_EOL, $names) . PHP_EOL;
file_put_contents($outputFile, $out);

echo "Sukses! Hasil urutan disimpan ke {$outputFile}\n";
