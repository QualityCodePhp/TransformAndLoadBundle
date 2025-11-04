<?php

declare(strict_types=1);

namespace FlavienMetivier\TransformAndLoadBundle\Loader;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;

/**
 * Doctrine-based data loader
 *
 * Loads data into Doctrine entities using property access
 */
class DoctrineLoader implements DataLoaderInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly PropertyAccessorInterface $propertyAccessor
    ) {
    }

    public function load(string $entityClass, array $data, array $context = []): object
    {
        $entity = $this->createOrFindEntity($entityClass, $data, $context);

        foreach ($data as $property => $value) {
            if ($this->propertyAccessor->isWritable($entity, $property)) {
                $this->propertyAccessor->setValue($entity, $property, $value);
            }
        }

        $this->entityManager->persist($entity);

        if (!($context['defer_flush'] ?? false)) {
            $this->entityManager->flush();
        }

        return $entity;
    }

    public function loadCollection(string $entityClass, array $dataCollection, array $context = []): array
    {
        $entities = [];

        foreach ($dataCollection as $data) {
            $entities[] = $this->load($entityClass, $data, ['defer_flush' => true, ...$context]);
        }

        if (!($context['defer_flush'] ?? false)) {
            $this->entityManager->flush();
        }

        return $entities;
    }

    public function flush(): void
    {
        $this->entityManager->flush();
    }

    /**
     * Create a new entity or find an existing one based on context
     */
    private function createOrFindEntity(string $entityClass, array $data, array $context): object
    {
        // If identifier is provided in context, try to find existing entity
        if (isset($context['identifier'])) {
            $identifierField = $context['identifier'];
            $identifierValue = $data[$identifierField] ?? null;

            if ($identifierValue !== null) {
                $entity = $this->entityManager->getRepository($entityClass)->findOneBy([
                    $identifierField => $identifierValue,
                ]);

                if ($entity !== null) {
                    return $entity;
                }
            }
        }

        // Create new entity
        return new $entityClass();
    }
}
