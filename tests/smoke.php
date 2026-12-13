<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';

use App\Kernel;
use GalacticShrine\Ender\Console\Output\BufferedOutput;
use GalacticShrine\Ender\HttpFoundation\Request;

$Root = dirname(__DIR__);

// Each smoke process uses an isolated JSON configuration, never the application's saved settings.
$_SERVER['APP_ENV'] = 'test';
$_SERVER['ENDER_CONFIG_BACKEND'] = 'json';
$_SERVER['ENDER_CONFIG_PATH'] = sys_get_temp_dir() . '/ender-smoke-config-' . bin2hex(random_bytes(8));
$_SERVER['ENDER_CONFIG_KEY'] = 'smoke';
mkdir($_SERVER['ENDER_CONFIG_PATH'], 0700);
$ConfigurationDirectory = $_SERVER['ENDER_CONFIG_PATH'];
register_shutdown_function(static function () use ($ConfigurationDirectory): void {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($ConfigurationDirectory, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $File) {
        $File->isDir() ? rmdir($File->getPathname()) : unlink($File->getPathname());
    }
    rmdir($ConfigurationDirectory);
});
$Initial = json_decode(file_get_contents($Root . '/resources/configuration.initial.json'), true, flags: JSON_THROW_ON_ERROR);
if (($Initial['parameters']['doctrine']['connection'] ?? null) === '%bootstrap.connection%') {
    // Smoke only checks boot/commands for SQL profiles; database.php covers the selected SQL store and ORM.
    $Initial['parameters']['doctrine']['connection'] = ['driver' => 'pdo_sqlite', 'memory' => true];
}
$Initial['parameters']['controller_demo']['session_path'] = $ConfigurationDirectory . '/sessions';
\GalacticShrine\Ender\Application\ConfigurationDocument::Validate($Initial);
(new \GalacticShrine\Ender\Storage\JsonStore($ConfigurationDirectory))->Save('smoke', 0, $Initial);
$Manifest = json_decode(file_get_contents($Root . '/composer.json'), true, flags: JSON_THROW_ON_ERROR);
$Profile = $Manifest['extra']['ender'];
$Check = static function (bool $Condition, string $Message): void {
    if (!$Condition) { throw new RuntimeException($Message); }
};
$Output = new BufferedOutput();
$Check((new Kernel($Root))->Console(['about'], $Output) === 0, 'about failed');
$Check($Output->GetStdout() !== '', 'about returned no identity');

if ($Profile['profile'] === 'cli') {
    $Command = is_file($Root . '/src/Command/DemoCommand.php') ? 'demo:run' : 'hello';
    $Output = new BufferedOutput();
    $Check((new Kernel($Root))->Console([$Command], $Output) === 0, 'CLI scenario failed');
    $Check($Output->GetStdout() !== '', 'CLI scenario produced no output');
} elseif ($Profile['storage'] === 'none') {
    if (is_file($Root . '/src/Controller/ProfileController.php')) {
        $Get = (new Kernel($Root))->Handle(new Request('GET', '/profile'));
        $Check($Get->StatusCode === 200 && count($Get->Cookies) === 1, 'Profile form/session failed');
        preg_match('/name="_csrf_token" value="([^"]+)"/', $Get->Content, $Match);
        $Cookie = $Get->Cookies[0]->Name . '=' . $Get->Cookies[0]->Value;
        $Check(isset($Match[1]), 'CSRF token missing');
        $Post = new Request('POST', '/profile', ['cookie' => $Cookie, 'content-type' => 'application/x-www-form-urlencoded'],
            http_build_query(['_csrf_token' => $Match[1]]));
        $Check((new Kernel($Root))->Handle($Post)->StatusCode === 200, 'Valid CSRF submission failed');
        $Check((new Kernel($Root))->Handle($Post)->StatusCode === 403, 'Reused CSRF token accepted');
    } elseif ($Profile['profile'] === 'api') {
        $Response = (new Kernel($Root))->Handle(new Request('GET', '/api/hello/Luna'));
        $Check($Response->StatusCode === 200 && str_contains($Response->Content, 'Hello Luna'), 'API routing failed');
        $Health = (new Kernel($Root))->Handle(new Request('GET', '/health/live'));
        $Check($Health->StatusCode === 200, 'Health route failed');
        if (is_file($Root . '/src/EventSubscriber/RuntimeHeaderMiddleware.php')) {
            $Check($Health->Header('x-ender-runtime') === 'http', 'Middleware header missing');
        }
    } else {
        foreach (['fr', 'en'] as $Locale) {
            $Response = (new Kernel($Root))->Handle(new Request('GET', '/', Query: ['lang' => $Locale]));
            $Check($Response->StatusCode === 200, 'Web homepage failed for ' . $Locale);
            $Check(str_contains($Response->Content, '<html lang="' . $Locale . '">'), 'Incorrect page locale');
            $Check(preg_match('~href="/CSS/ender(?:\.[a-f0-9]{64})?\.css"~', $Response->Content) === 1, 'Asset URL missing');
        }
    }
    $Check((new Kernel($Root))->Handle(new Request('GET', '/missing-route'))->StatusCode === 404, 'Missing route is not 404');
}
echo $Manifest['name'] . ": application checks passed.\n";

$Form = (new Kernel($Root))->Handle(new Request('GET', '/controllers'));
$Check($Form->StatusCode === 200 && count($Form->Cookies) === 1, 'Controller demo form/session failed');
preg_match('/name="_csrf_token" value="([^"]+)"/', $Form->Content, $Token);
$Check(isset($Token[1]), 'Controller demo token missing');
$Cookie = $Form->Cookies[0]->Name . '=' . $Form->Cookies[0]->Value;
$Post = new Request('POST', '/controllers/flash', ['cookie' => $Cookie, 'content-type' => 'application/x-www-form-urlencoded'], http_build_query(['_csrf_token' => $Token[1]]));
$Saved = (new Kernel($Root))->Handle($Post);
$Check($Saved->StatusCode === 303 && $Saved->Header('location') === '/controllers', 'Named redirect failed');
$Check((new Kernel($Root))->Handle($Post)->StatusCode === 403, 'Reused controller CSRF token accepted');
$Page = (new Kernel($Root))->Handle(new Request('GET', '/controllers', ['cookie' => $Cookie]));
$Check(str_contains($Page->Content, 'Le message flash a survécu'), 'Flash did not survive redirect');
$Check($Page->Header('cache-control') === 'private, no-store', 'Flash response must not be shared by caches');
$Reload = (new Kernel($Root))->Handle(new Request('GET', '/controllers', ['cookie' => $Cookie]));
$Check(!str_contains($Reload->Content, 'Le message flash a survécu'), 'Flash displayed twice');
$Json = (new Kernel($Root))->Handle(new Request('GET', '/controllers/json'));
$Check($Json->StatusCode === 200 && json_decode($Json->Content, true)['controller'] === 'AbstractController', 'Controller JSON response failed');
echo "ender/demo-web: AbstractController render, CSRF, POST/redirect/GET, flash consumption and JSON passed.\n";
