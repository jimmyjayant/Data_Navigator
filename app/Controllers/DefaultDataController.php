<?php
declare(strict_types=1);

namespace App\Controllers;

use GuzzleHttp\Psr7\ServerRequest;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;

class DefaultDataController
{
    public function index(ServerRequest $request, $args) : Response
    {
        // Page Number
        $id = $args['id'];

        ob_start();
        require_once(dirname(__DIR__) . "/Models/pagination.php");
        $content = ob_get_clean();
        
        $stream = Utils::streamFor($content);
        $response = new Response;
        $response = $response->withBody($stream);
        return $response;
    }
}
?>
