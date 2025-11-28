<?php
namespace BF13\Component\ServiceAnnotationPass;

interface ServiceTagInterface
{

    public function getName(): string;

    public function getAttributes(): array;
}