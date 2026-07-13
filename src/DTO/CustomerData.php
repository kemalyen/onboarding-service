<?php

declare(strict_types=1);

namespace App\DTO;

use App\Validation\Length;
use App\Validation\Required;
use Symfony\Component\HttpFoundation\Request;

class CustomerData
{
    #[Required]
    #[Length(5, 10)]
    private ?string $name = '';

    #[Required]
    #[Length(15, 100)]
    private ?string $email = '';

    #[Required]
    #[Length(5, 10)]
    private ?string $product = '';

    public static function fromRequest(Request $request): self
    {
        $dto = new self();

        if (!str_starts_with($request->headers->get('Content-Type', ''), 'application/json')) {
            return $dto;
        }

        $content = $request->getContent();

        if (empty($content)) {
            return $dto;
        }

        $customerData = json_decode($content, false);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $dto;
        }

        $dto->name = $customerData->name ?? '';
        $dto->email = $customerData->email ?? '';
        $dto->product = $customerData->product ?? '';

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
