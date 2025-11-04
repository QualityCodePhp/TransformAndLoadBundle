<?php

declare(strict_types=1);

namespace FlavienMetivier\TransformAndLoadBundle\Tests\Loader;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use FlavienMetivier\TransformAndLoadBundle\Loader\DoctrineLoader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PropertyAccess\PropertyAccessor;

class DoctrineLoaderTest extends TestCase
{
    private EntityManagerInterface $entityManager;
    private DoctrineLoader $loader;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->loader = new DoctrineLoader(
            $this->entityManager,
            new PropertyAccessor()
        );
    }

    public function testLoad(): void
    {
        $data = [
            'name' => 'Test Product',
            'price' => 10.99,
        ];

        $this->entityManager
            ->expects($this->once())
            ->method('persist');

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $entity = $this->loader->load(TestEntity::class, $data);

        $this->assertInstanceOf(TestEntity::class, $entity);
        $this->assertSame('Test Product', $entity->name);
        $this->assertSame(10.99, $entity->price);
    }

    public function testLoadWithDeferFlush(): void
    {
        $data = ['name' => 'Test'];

        $this->entityManager
            ->expects($this->once())
            ->method('persist');

        $this->entityManager
            ->expects($this->never())
            ->method('flush');

        $this->loader->load(TestEntity::class, $data, ['defer_flush' => true]);
    }

    public function testLoadCollection(): void
    {
        $dataCollection = [
            ['name' => 'Product 1', 'price' => 10.99],
            ['name' => 'Product 2', 'price' => 20.99],
        ];

        $this->entityManager
            ->expects($this->exactly(2))
            ->method('persist');

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $entities = $this->loader->loadCollection(TestEntity::class, $dataCollection);

        $this->assertCount(2, $entities);
        $this->assertSame('Product 1', $entities[0]->name);
        $this->assertSame('Product 2', $entities[1]->name);
    }

    public function testLoadExistingEntity(): void
    {
        $data = ['id' => 1, 'name' => 'Updated Name'];

        $existingEntity = new TestEntity();
        $existingEntity->id = 1;
        $existingEntity->name = 'Old Name';

        $repository = $this->createMock(EntityRepository::class);
        $repository
            ->expects($this->once())
            ->method('findOneBy')
            ->with(['id' => 1])
            ->willReturn($existingEntity);

        $this->entityManager
            ->expects($this->once())
            ->method('getRepository')
            ->willReturn($repository);

        $this->entityManager
            ->expects($this->once())
            ->method('persist');

        $entity = $this->loader->load(TestEntity::class, $data, ['identifier' => 'id']);

        $this->assertSame($existingEntity, $entity);
        $this->assertSame('Updated Name', $entity->name);
    }
}

class TestEntity
{
    public ?int $id = null;
    public ?string $name = null;
    public ?float $price = null;
}
