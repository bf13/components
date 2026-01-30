<?php

namespace BF13\Component\Storage\DoctrineUnit\Mapping;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
final class DQL
{
    public $path;

    public function __construct(?string $path = null)
    {
        $this->path = $path;
    }
}
