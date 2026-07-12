<?php

namespace App\Validation;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
class Required extends ValidationRule
{
    public function __construct(string $message = 'This field is required')
    {
        parent::__construct($message);
    }
    
    public function validate(mixed $value): bool
    {
        if (is_string($value)) {
            return trim($value) !== '';
        }
        
        return $value !== null && $value !== '';
    }
}