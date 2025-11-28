<?php
namespace BF13\Component\Breadcrumb;

interface BreadcrumbConditionServiceInterface
{
    public function evaluate(string $key, array $item): mixed;
}
