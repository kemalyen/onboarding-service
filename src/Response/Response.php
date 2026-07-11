<?php
namespace App\Response;

interface Response
{
    public function view(int $httpCode = 200, array $data): void;
}