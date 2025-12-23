<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting static export...\n";

$distPath = public_path('../dist');

// 1. Clean/Create dist directory
if (File::exists($distPath)) {
    File::deleteDirectory($distPath);
}
File::makeDirectory($distPath);

// 2. Copy public assets
echo "Copying public assets...\n";
File::copyDirectory(public_path(), $distPath);

// Remove dynamic files
if (File::exists($distPath . '/index.php')) File::delete($distPath . '/index.php');
if (File::exists($distPath . '/.htaccess')) File::delete($distPath . '/.htaccess');

// 3. Render View
echo "Rendering portfolio view...\n";
// Mock request to ensure route() helpers work reasonably
app('url')->forceRootUrl(''); 

try {
    $html = View::make('portfolio')->render();

    // 4. Fix asset URLs if necessary
    // Laravel might generate http://localhost/build/... 
    // We want /build/...
    // Since we forced root url to empty, it might be just /build... which is good.
    
    // Just in case, replace any remaining localhost references
    $html = str_replace('http://localhost', '', $html);
    
    // Save index.html
    File::put($distPath . '/index.html', $html);
    
    echo "Export successful! Files are in 'dist' directory.\n";
    echo "You can drag and drop the 'dist' folder to Netlify or Vercel.\n";

} catch (\Exception $e) {
    echo "Error rendering view: " . $e->getMessage() . "\n";
    exit(1);
}
