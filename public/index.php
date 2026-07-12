<?php

declare(strict_types=1);
use App\Customer;
use App\CustomerData;
use App\Onboarding;
use App\ProcessServices;
use App\Response\JsonResponse;
use App\Response\Response;
use App\Response\XmlResponse;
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