<?php

declare(strict_types=1);

namespace FlavienMetivier\TransformAndLoadBundle;

use FlavienMetivier\TransformAndLoadBundle\Loader\DataLoaderInterface;
use FlavienMetivier\TransformAndLoadBundle\Transformer\DataTransformerInterface;

/**
 * Main service combining transformation and loading
 */
class TransformAndLoadService
{
    public function __construct(
        private readonly DataTransformerInterface $transformer,
        private readonly DataLoaderInterface $loader
    ) {
    }

    /**
     * Transform and load data into an entity
     *
     * @param class-string $entityClass The entity class name
     * @param array<string, mixed> $data Raw data to transform and load
     * @param array<string, mixed> $context Context for transformation and loading
     * @return object The created/updated entity
     */
    public function transformAndLoad(string $entityClass, array $data, array $context = []): object
    {
        $transformedData = $this->transformer->transform($data, $context);

        return $this->loader->load($entityClass, $transformedData, $context);
    }

    /**
     * Transform and load multiple data entries
     *
     * @param class-string $entityClass The entity class name
     * @param array<int, array<string, mixed>> $dataCollection Collection of data to transform and load
     * @param array<string, mixed> $context Context for transformation and loading
     * @return array<int, object> Array of created/updated entities
     */
    public function transformAndLoadCollection(string $entityClass, array $dataCollection, array $context = []): array
    {
        $transformedCollection = \array_map(
            fn (array $data) => $this->transformer->transform($data, $context),
            $dataCollection
        );

        return $this->loader->loadCollection($entityClass, $transformedCollection, $context);
    }

    /**
     * Flush pending changes to the database
     */
    public function flush(): void
    {
        $this->loader->flush();
    }
}
