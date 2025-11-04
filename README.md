# TransformAndLoadBundle

A modern Symfony bundle for transforming and loading data into Doctrine entities with support for **Symfony 6.4+ and 7.x**.

## Features

- 🚀 **Modern Symfony Integration**: Full support for Symfony 6.4, 7.0, and beyond
- 🔄 **Flexible Data Transformation**: Chain multiple transformers with custom logic
- 💾 **Doctrine Integration**: Seamless entity loading and persistence
- ⚡ **Autowiring & Autoconfiguration**: Modern service container configuration
- 🎯 **Type-Safe**: Full PHP 8.1+ type declarations
- 🔧 **Extensible**: Easy to create custom transformers and loaders

## Requirements

- PHP 8.1 or higher
- Symfony 6.4 or 7.x
- Doctrine ORM 2.14+ or 3.0+

## Installation

```bash
composer require flavien-metivier/transform-and-load-bundle
```

If you're not using Symfony Flex, manually register the bundle in `config/bundles.php`:

```php
return [
    // ...
    FlavienMetivier\TransformAndLoadBundle\TransformAndLoadBundle::class => ['all' => true],
];
```

## Usage

### Basic Example

```php
use FlavienMetivier\TransformAndLoadBundle\TransformAndLoadService;

class DataImportController
{
    public function __construct(
        private readonly TransformAndLoadService $transformAndLoadService
    ) {
    }

    public function import(): void
    {
        $rawData = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email_address' => 'john@example.com',
        ];

        $context = [
            'type' => 'generic',
            'mapping' => [
                'firstName' => 'first_name',
                'lastName' => 'last_name',
                'email' => 'email_address',
            ],
        ];

        // Transform and load into entity
        $user = $this->transformAndLoadService->transformAndLoad(
            User::class,
            $rawData,
            $context
        );
    }
}
```

### Loading Collections

```php
$rawDataCollection = [
    ['name' => 'Product 1', 'price' => 10.99],
    ['name' => 'Product 2', 'price' => 20.99],
    ['name' => 'Product 3', 'price' => 30.99],
];

$context = [
    'type' => 'generic',
    'defer_flush' => false, // Auto-flush after loading all
];

$products = $this->transformAndLoadService->transformAndLoadCollection(
    Product::class,
    $rawDataCollection,
    $context
);
```

### Updating Existing Entities

```php
$context = [
    'type' => 'generic',
    'identifier' => 'id', // Field to use for finding existing entity
    'defer_flush' => false,
];

$entity = $this->transformAndLoadService->transformAndLoad(
    Product::class,
    ['id' => 1, 'name' => 'Updated Product'],
    $context
);
```

### Creating Custom Transformers

```php
use FlavienMetivier\TransformAndLoadBundle\Transformer\DataTransformerInterface;

#[AsTaggedItem('transform_and_load.transformer')]
class UserTransformer implements DataTransformerInterface
{
    public function transform(array $data, array $context = []): array
    {
        return [
            'username' => strtolower($data['email']),
            'email' => $data['email'],
            'fullName' => $data['first_name'] . ' ' . $data['last_name'],
            'createdAt' => new \DateTimeImmutable(),
        ];
    }

    public function supports(string $type): bool
    {
        return $type === 'user';
    }
}
```

### Advanced Transformation with Callbacks

```php
$context = [
    'type' => 'generic',
    'mapping' => [
        'name' => 'product_name',
        'price' => fn(array $data) => (float) $data['price_cents'] / 100,
        'createdAt' => fn() => new \DateTimeImmutable(),
        'category' => function(array $data, array $context) {
            return $this->categoryRepository->find($data['category_id']);
        },
    ],
];
```

## Architecture

### Services

- **TransformAndLoadService**: Main service combining transformation and loading
- **DataTransformerInterface**: Interface for creating custom transformers
- **ChainTransformer**: Delegates to specific transformers based on type
- **GenericTransformer**: Generic transformer with field mapping support
- **DataLoaderInterface**: Interface for creating custom loaders
- **DoctrineLoader**: Loads data into Doctrine entities

### Configuration

The bundle uses modern Symfony autowiring and autoconfiguration. All services are automatically registered and available for dependency injection.

Custom transformers are automatically registered when tagged with `transform_and_load.transformer`:

```yaml
services:
    App\Transformer\MyCustomTransformer:
        tags: ['transform_and_load.transformer']
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This bundle is released under the MIT License. See the [LICENSE](LICENSE) file for details.

## Compatibility

- ✅ Symfony 6.4 LTS
- ✅ Symfony 7.0+
- ✅ PHP 8.1, 8.2, 8.3+
- ✅ Doctrine ORM 2.14+ and 3.0+

## Modern Symfony Features Used

- Type declarations with PHP 8.1+
- Constructor property promotion
- Readonly properties
- Autowiring and autoconfiguration
- Tagged iterators
- Modern bundle structure
