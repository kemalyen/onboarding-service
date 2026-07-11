<?php
namespace App\Response;

class JsonResponse implements Response
{
    public function view(int $httpCode = 200, array $data): void
    {
        // remove any string that could create an invalid JSON 
        // such as PHP Notice, Warning, logs...
        ob_start();
        ob_clean();

        // this will clean up any previously added headers, to start clean
        header_remove();

        header('Content-type: application/json');
        http_response_code($httpCode);
        echo json_encode($data);
        exit();
    }
}