<?php

declare(strict_types=1);

namespace FlavienMetivier\TransformAndLoadBundle\Tests\Transformer;

use FlavienMetivier\TransformAndLoadBundle\Transformer\GenericTransformer;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PropertyAccess\PropertyAccessor;

class GenericTransformerTest extends TestCase
{
    private GenericTransformer $transformer;

    protected function setUp(): void
    {
        $this->transformer = new GenericTransformer(new PropertyAccessor());
    }

    public function testTransformWithMapping(): void
    {
        $data = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email_address' => 'john@example.com',
        ];

        $context = [
            'mapping' => [
                'firstName' => 'first_name',
                'lastName' => 'last_name',
                'email' => 'email_address',
            ],
        ];

        $result = $this->transformer->transform($data, $context);

        $this->assertSame('John', $result['firstName']);
        $this->assertSame('Doe', $result['lastName']);
        $this->assertSame('john@example.com', $result['email']);
    }

    public function testTransformWithCallable(): void
    {
        $data = ['price_cents' => 1099];

        $context = [
            'mapping' => [
                'price' => fn(array $data) => $data['price_cents'] / 100,
            ],
        ];

        $result = $this->transformer->transform($data, $context);

        $this->assertSame(10.99, $result['price']);
    }

    public function testTransformWithoutMapping(): void
    {
        $data = ['name' => 'Test', 'value' => 123];

        $result = $this->transformer->transform($data);

        $this->assertSame($data, $result);
    }

    public function testSupports(): void
    {
        $this->assertTrue($this->transformer->supports('generic'));
        $this->assertFalse($this->transformer->supports('other'));
    }
}
