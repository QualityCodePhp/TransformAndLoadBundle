<?php

declare(strict_types=1);

namespace FlavienMetivier\TransformAndLoadBundle\Transformer;

use FlavienMetivier\TransformAndLoadBundle\Exception\TransformerNotFoundException;

/**
 * Chain transformer that delegates to specific transformers based on type
 */
class ChainTransformer implements DataTransformerInterface
{
    /**
     * @param iterable<DataTransformerInterface> $transformers
     */
    public function __construct(
        private readonly iterable $transformers = []
    ) {
    }

    public function transform(array $data, array $context = []): array
    {
        $type = $context['type'] ?? throw new \InvalidArgumentException('Type must be specified in context');

        foreach ($this->transformers as $transformer) {
            if ($transformer->supports($type)) {
                return $transformer->transform($data, $context);
            }
        }

        throw new TransformerNotFoundException(\sprintf('No transformer found for type "%s"', $type));
    }

    public function supports(string $type): bool
    {
        foreach ($this->transformers as $transformer) {
            if ($transformer->supports($type)) {
                return true;
            }
        }

        return false;
    }
}
