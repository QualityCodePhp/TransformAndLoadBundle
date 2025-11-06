<?php

declare(strict_types=1);

namespace QualityCode\TransformAndLoadBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

/**
 * Transform and Load Bundle for Symfony
 *
 * This bundle provides services to transform data and load it into Doctrine entities.
 */
class QualityCodeTransformAndLoadBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
