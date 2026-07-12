<?php

declare(strict_types=1);

use Amp\ByteStream\WritableResourceStream;
use App\Onboarding;
use App\Response\JsonResponse;
use App\Response\Response;
use App\Response\XmlResponse;
use function Amp\ByteStream\getStdout;
error_reporting(E_ALL);

// Delegate static file requests back to the PHP built-in webserver
if (PHP_SAPI === 'cli-server' && $_SERVER['SCRIPT_FILENAME'] !== __FILE__) {
    return false;
}
chdir(dirname(__DIR__));
require 'vendor/autoload.php';


use App\Container;
use App\Application;
use Symfony\Component\HttpFoundation\Request;


$data_file = __DIR__ . '/../data/avocado_full.csv';
$readableStream = Amp\File\openFile($data_file, 'r');

$writableStream = new WritableResourceStream(STDOUT);
 

while (($chunk = $readableStream->read()) !== null) {
   $writableStream->write($chunk);
}
$writableStream->end();
die('done');
dd($contents);

$dotenv = Dotenv\Dotenv::createImmutable('./');
$dotenv->load();

$requsest = Request::createFromGlobals();

$container = new Container();

$container->set(Request::class, function () {
    return Request::createFromGlobals();
});

$container->set(Response::class, function (Container $container) {
    $request = $container->get(Request::class);
    $type = $request->headers->get('Accept');
    return match ($type) {
        'application/json' => new JsonResponse(),
        'application/xml' => new XmlResponse(),
        default => new JsonResponse(),
    };
});

$application = new Application($container);
$application->run(Onboarding::class);