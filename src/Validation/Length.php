<?php

namespace App\Validation;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
class Length extends ValidationRule
{
    public function __construct(
        public ?int $min = null,
        public ?int $max = null,
        string $message = ''
    ) {
        if (empty($message)) {
            if ($min && $max) {
                $message = "Length must be between {$min} and {$max} characters";
            } elseif ($min) {
                $message = "Length must be at least {$min} characters";
            } elseif ($max) {
                $message = "Length must be at most {$max} characters";
            }
        }
        
       parent::__construct($message);
    }
    
    public function validate(mixed $value): bool
    {
        $length = is_string($value) ? mb_strlen($value) : count($value);
        
        if ($this->min !== null && $length < $this->min) {
            return false;
        }
        
        if ($this->max !== null && $length > $this->max) {
            return false;
        }
        
        return true;
    }
}