<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$compiler = $app->make('Illuminate\View\Compilers\BladeCompiler');
$path = 'resources/views/home.blade.php';
$compiled = $compiler->compileString(file_get_contents($path));
file_put_contents('compiled_home.php', $compiled);
echo "Compiled successfully. Total lines: " . count(explode("\n", $compiled)) . "\n";

// Now check for parse errors
$tempFile = 'temp_compiled.php';
file_put_contents($tempFile, '<?php ' . $compiled);
$output = shell_exec('php -l ' . escapeshellarg($tempFile) . ' 2>&1');
echo $output;

