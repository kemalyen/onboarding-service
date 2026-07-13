<?php

declare(strict_types=1);

use App\DTO\CustomerData;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

final class CustomerDataTest extends TestCase
{
    public function testFromRequestWithValidJsonData(): void
    {
        $request = new Request(
            [],
            [],
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            '{"name": "John", "email": "john@example.com", "product": "Laptop"}'
        );

        $customerData = CustomerData::fromRequest($request);

        $this->assertSame('John', $customerData->getName());
        $this->assertSame('john@example.com', $customerData->getEmail());
        $this->assertSame('Laptop', $customerData->getProduct());
    }

    public function testFromRequestWithMissingFieldsReturnsEmptyStrings(): void
    {
        $request = new Request(
            [],
            [],
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            '{"name": "John"}'
        );

        $customerData = CustomerData::fromRequest($request);

        $this->assertSame('John', $customerData->getName());
        $this->assertSame('', $customerData->getEmail());
        $this->assertSame('', $customerData->getProduct());
    }

    public function testFromRequestWithNonJsonContentTypeReturnsEmptyDto(): void
    {
        $request = new Request(
            [],
            [],
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'text/plain'],
            '{"name": "John", "email": "john@example.com", "product": "Laptop"}'
        );

        $customerData = CustomerData::fromRequest($request);

        $this->assertSame('', $customerData->getName());
        $this->assertSame('', $customerData->getEmail());
        $this->assertSame('', $customerData->getProduct());
    }

    public function testFromRequestWithEmptyContentReturnsEmptyDto(): void
    {
        $request = new Request(
            [],
            [],
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            ''
        );

        $customerData = CustomerData::fromRequest($request);

        $this->assertSame('', $customerData->getName());
        $this->assertSame('', $customerData->getEmail());
        $this->assertSame('', $customerData->getProduct());
    }

    public function testFromRequestWithInvalidJsonReturnsEmptyDto(): void
    {
        $request = new Request(
            [],
            [],
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            'not valid json'
        );

        $customerData = CustomerData::fromRequest($request);

        $this->assertSame('', $customerData->getName());
        $this->assertSame('', $customerData->getEmail());
        $this->assertSame('', $customerData->getProduct());
    }

    public function testFromRequestWithNullValuesReturnsEmptyStrings(): void
    {
        $request = new Request(
            [],
            [],
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            '{"name": null, "email": null, "product": null}'
        );

        $customerData = CustomerData::fromRequest($request);

        $this->assertSame('', $customerData->getName());
        $this->assertSame('', $customerData->getEmail());
        $this->assertSame('', $customerData->getProduct());
    }

    public function testFromRequestWithNoContentTypeReturnsEmptyDto(): void
    {
        $request = new Request(
            [],
            [],
            [],
            [],
            [],
            [],
            '{"name": "John", "email": "john@example.com", "product": "Laptop"}'
        );

        $customerData = CustomerData::fromRequest($request);

        $this->assertSame('', $customerData->getName());
        $this->assertSame('', $customerData->getEmail());
        $this->assertSame('', $customerData->getProduct());
    }

    public function testFromRequestWithGetMethodStillParsesJsonBody(): void
    {
        $request = new Request(
            [],
            [],
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            '{"name": "Alice", "email": "alice@example.com", "product": "Book"}'
        );
        $request->setMethod('GET');

        $customerData = CustomerData::fromRequest($request);

        $this->assertSame('Alice', $customerData->getName());
        $this->assertSame('alice@example.com', $customerData->getEmail());
        $this->assertSame('Book', $customerData->getProduct());
    }

    public function testGettersReturnExpectedTypes(): void
    {
        $customerData = new CustomerData();

        $this->assertIsString($customerData->getName());
        $this->assertIsString($customerData->getEmail());
        $this->assertIsString($customerData->getProduct());
    }
}
