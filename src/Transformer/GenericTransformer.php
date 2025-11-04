<?php

declare(strict_types=1);

namespace FlavienMetivier\TransformAndLoadBundle\Transformer;

use Symfony\Component\PropertyAccess\PropertyAccessorInterface;

/**
 * Generic transformer that maps fields using a configuration
 */
class GenericTransformer implements DataTransformerInterface
{
    public function __construct(
        private readonly PropertyAccessorInterface $propertyAccessor,
        private readonly string $supportedType = 'generic'
    ) {
    }

    public function transform(array $data, array $context = []): array
    {
        $mapping = $context['mapping'] ?? [];

        if (empty($mapping)) {
            return $data;
        }

        $transformed = [];

        foreach ($mapping as $targetField => $sourceField) {
            if (\is_callable($sourceField)) {
                $transformed[$targetField] = $sourceField($data, $context);
            } elseif ($this->propertyAccessor->isReadable($data, $sourceField)) {
                $transformed[$targetField] = $this->propertyAccessor->getValue($data, $sourceField);
            } elseif (isset($data[$sourceField])) {
                $transformed[$targetField] = $data[$sourceField];
            }
        }

        return $transformed;
    }

    public function supports(string $type): bool
    {
        return $type === $this->supportedType;
    }
}
