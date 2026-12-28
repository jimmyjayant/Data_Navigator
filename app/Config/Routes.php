<?php
declare(strict_types=1);

// Include composer autoloader
require_once(dirname(__DIR__, 2) . "/vendor/autoload.php");

// Packages
use GuzzleHttp\Psr7\ServerRequest;
use League\Route\Router;
use HttpSoft\Emitter\SapiEmitter;




// Controllers
use App\Controllers\HomeController;
use App\Controllers\DefaultDataController;





// Creating the request object
$request = ServerRequest::fromGlobals();

// Creating the router instance
$router = new Router;

// Defining Routes

// GET Requests

// Homepage
$router->get("/", [HomeController::class, "index"]);

// Get Data API Endpoint
$router->get("/api/salaries/{id:number}", [DefaultDataController::class, "index"]);

$response = $router->dispatch($request);

// Echo or emit response
$emitter = new SapiEmitter;

$emitter->emit($response);
?>
