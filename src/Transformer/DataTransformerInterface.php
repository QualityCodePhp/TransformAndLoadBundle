<?php

declare(strict_types=1);

namespace FlavienMetivier\TransformAndLoadBundle\Transformer;

/**
 * Interface for data transformers
 *
 * Transforms raw data into a format suitable for entity loading
 */
interface DataTransformerInterface
{
    /**
     * Transform raw data into processed data
     *
     * @param array<string, mixed> $data Raw input data
     * @param array<string, mixed> $context Additional context for transformation
     * @return array<string, mixed> Transformed data
     */
    public function transform(array $data, array $context = []): array;

    /**
     * Check if this transformer supports the given data type
     *
     * @param string $type Data type identifier
     */
    public function supports(string $type): bool;
}
