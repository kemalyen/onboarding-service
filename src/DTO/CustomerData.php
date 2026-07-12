<?php
namespace App\DTO;

use App\Validation\Length;
use App\Validation\Required;
use Symfony\Component\HttpFoundation\Request;
class CustomerData
{
    #[Required]
    #[Length(5, 50)]

    private string $name;
    #[Required]
    #[Length(15, 100)]
    private string $email;

    #[Required]
    #[Length(3, 10)]
    private string $product;

    public static function fromRequest(Request $request): self
    {
        $dto = new self();
        if (0 === strpos($request->headers->get('Content-Type'), 'application/json')) {
            $customerData = json_decode($request->getContent(), false);
            $dto->name = $customerData->name ?? '';
            $dto->email = $customerData->email ?? '';
            $dto->product = $customerData->product ?? '';
        }
        return $dto;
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