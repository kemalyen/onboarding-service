<?php
namespace App\DTO;

use Symfony\Component\HttpFoundation\Request;
class CustomerData
{
    private string $name;
    private string $email;
    private string $product;
    public function __construct(private Request $request)
    {
        if (0 === strpos($this->request->headers->get('Content-Type'), 'application/json')) {
            $customerData = json_decode($this->request->getContent(), false);
            $this->name = $customerData->name ?? '';
            $this->email = $customerData->email ?? '';
            $this->product = $customerData->product ?? '';
        }

    }
    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getProduct(): string
    {
        return $this->product;
    }
}