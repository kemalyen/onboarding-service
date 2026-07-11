<?php
declare(strict_types=1);
namespace App;

use App\DTO\CustomerData;
use App\Response\Response;

final class Onboarding
{
    public function __construct(private CustomerData $customerData, private Response $response)
    {
    }
    public function handle(): void
    { 
        $data = [
            'name' => $this->customerData->getName(),
            'email' => $this->customerData->getEmail(),
            'product' => $this->customerData->getProduct(),
        ];

        $this->response->view(200, $data);
    }
}