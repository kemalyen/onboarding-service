<?php

declare(strict_types=1);

namespace App;

use App\DTO\CustomerData;
use App\Response\Response;
use App\Services\EmailService;
use App\Services\InvoiceService;
use App\Services\StockService;
use App\Validation\Validator;
use Symfony\Component\HttpFoundation\Request;

final class Onboarding
{
    public function __construct(
        private Response $response,
        private Request $request,
        private Validator $validator
    ) {}
    public function handle(): void
    {
        if ('POST' != $this->request->getMethod()) {
            $this->response->view(500, ['error' => 'Only POST method is accepted!']);
        }

        $customerData = CustomerData::fromRequest($this->request);

        if (!$this->validator->validate($customerData)) {

            $this->response->view(422, $this->validator->getErrors());
        }

        $data = [
            'name' => $customerData->getName(),
            'email' => $customerData->getEmail(),
            'product' => $customerData->getProduct(),
        ];


        $processServices = ProcessServices::getInstance();

        $processServices->attach(new EmailService());
        $processServices->attach(new StockService());
        $processServices->attach(new InvoiceService());
        $processServices->notify();
        $this->response->view(200, $data);
    }
}
