<?php
declare(strict_types=1);
namespace App;

use App\DTO\CustomerData;
use App\Response\Response;
use App\Services\EmailService;
use App\Services\InvoiceService;
use App\Services\StockService;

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


         $processServices = ProcessServices::getInstance();

        $processServices->attach(new EmailService());
        $processServices->attach(new StockService());
        $processServices->attach(new InvoiceService());
        $processServices->notify(); 
        $this->response->view(200, $data);
    }
}