<?php
namespace App\Response;

interface Response
{
    public function view(?int $httpCode, ?array $data): void;
}