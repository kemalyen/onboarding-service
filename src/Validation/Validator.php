<?php

namespace App\Validation;

use ReflectionAttribute;
use ReflectionClass;
use ReflectionProperty;

class Validator
{
    private array $errors = [];
    
    public function validate(object $object): bool
    {
        $this->errors = [];
        $reflection = new ReflectionClass($object);
        
        foreach ($reflection->getProperties() as $property) {
            $this->validateProperty($object, $property);
        }
        
        return empty($this->errors);
    }
    
    private function validateProperty(object $object, ReflectionProperty $property): void
    {
        $property->isPrivateSet();
        $value = $property->getValue($object);
        $propertyName = $property->getName();
        
        $attributes = $property->getAttributes(
            ValidationRule::class,
            ReflectionAttribute::IS_INSTANCEOF
        );
        
        foreach ($attributes as $attribute) {
            $rule = $attribute->newInstance();
            
            if (!$rule->validate($value)) {
                $this->errors[$propertyName][] = $rule->message;
            }
        }
    }
    
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    public function getErrorsForProperty(string $propertyName): array
    {
        return $this->errors[$propertyName] ?? [];
    }
    
    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }
    
    public function getFirstError(): ?string
    {
        foreach ($this->errors as $propertyErrors) {
            if (!empty($propertyErrors)) {
                return $propertyErrors[0];
            }
        }
        
        return null;
    }
}