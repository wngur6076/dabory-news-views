<?php
// Integration check with a real tenant bootstrap, run once per source mode.
if (PHP_SAPI !== 'cli') { exit(1); }
$mode = $argv[1] ?? 'unset';
$tenant = $argv[2] ?? '/var/www/html/normaluser/public_html';
$_SERVER['SCRIPT_FILENAME'] = $tenant . '/public/index.php';
$settings = ['DBR_THEME' => 'nsh01m01b01x', 'APP_RUNNING_IN_CONSOLE' => 'false'];
if ($mode !== 'unset') { $settings['DBR_NEWS_VIEW_SOURCE'] = $mode; }
foreach ($settings as $key => $value) {
    putenv($key . '=' . $value);
    $_ENV[$key] = $_SERVER[$key] = $value;
}
require $tenant . '/vendor/autoload.php';
$app = require $tenant . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
set_exception_handler(function (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
});
$theme = $tenant . '/dabory/themes/nsh01m01b01x';
$core = realpath($tenant . '/resources/views/front/dabory/pro/news');
$package = $theme . '/vendor/dabory/news-views/resources/views/news';
$prefix = 'front.dabory.pro.news.';
$factory = $app->make('view');
$composer = in_array($mode, ['composer', 'vendor'], true);
$count = 0;
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($core, FilesystemIterator::SKIP_DOTS)) as $file) {
    if (substr($file->getPathname(), -10) !== '.blade.php') { continue; }
    $relative = substr($file->getPathname(), strlen($core) + 1);
    $viewName = $prefix . str_replace('/', '.', substr($relative, 0, -10));
    $override = $theme . '/pro/resources/views/news/' . $relative;
    $expected = is_file($override) ? $override : ($composer ? $package : $core) . '/' . $relative;
    $view = $factory->make($viewName);
    $factory->callComposer($view);
    if (realpath($view->getPath()) !== realpath($expected)) { throw new RuntimeException('Wrong source: ' . $viewName); }
    if (!is_file($package . '/' . $relative) || hash_file('sha256', $file->getPathname()) !== hash_file('sha256', $package . '/' . $relative)) {
        throw new RuntimeException('Package differs from standard: ' . $relative);
    }
    $count++;
}
if ($composer) {
    $finder = new App\Services\NewsViewFinder(new Illuminate\View\FileViewFinder(new Illuminate\Filesystem\Filesystem(), []), new App\Services\NewsViewSource());
    foreach (['dbrx2610.families.h01.top', 'dbrx2610.partials.section', 'dbrx2610.layouts.details-plain'] as $name) {
        if (strpos($finder->find($prefix . $name), '/vendor/dabory/news-views/') === false) { throw new RuntimeException('Depends on standard finder'); }
    }
    $source = new App\Services\NewsViewSource('/nonexistent-other-theme');
    try {
        $source->path($prefix . 'dbrx2610.families.h01.top');
        throw new RuntimeException('Missing package silently fell back');
    } catch (InvalidArgumentException $expected) { }
}
$html = $factory->make($prefix . 'dbrx2610.families.m01.index', [
    'publishedSections' => new App\Services\NewsPublishedSections([], [], true),
])->render();
if (strpos($html, 'm62-main dbr-news-width') === false) { throw new RuntimeException('Main rendering failed'); }
echo "PASS $mode ($count views, package hashes, overrides, nested rendering)\n";
