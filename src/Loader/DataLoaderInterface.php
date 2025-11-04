<?php

declare(strict_types=1);

namespace FlavienMetivier\TransformAndLoadBundle\Loader;

/**
 * Interface for data loaders
 *
 * Loads transformed data into Doctrine entities
 */
interface DataLoaderInterface
{
    /**
     * Load data into an entity
     *
     * @param class-string $entityClass The entity class name
     * @param array<string, mixed> $data The data to load
     * @param array<string, mixed> $context Additional context for loading
     * @return object The created/updated entity
     */
    public function load(string $entityClass, array $data, array $context = []): object;

    /**
     * Load multiple data entries
     *
     * @param class-string $entityClass The entity class name
     * @param array<int, array<string, mixed>> $dataCollection Collection of data to load
     * @param array<string, mixed> $context Additional context for loading
     * @return array<int, object> Array of created/updated entities
     */
    public function loadCollection(string $entityClass, array $dataCollection, array $context = []): array;

    /**
     * Flush pending changes to the database
     */
    public function flush(): void;
}
