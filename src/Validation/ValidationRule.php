<?php
namespace App\Validation;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::IS_REPEATABLE)]
 class ValidationRule
{
    public function __construct(
        public string $message = ''
    ) {}
     
}