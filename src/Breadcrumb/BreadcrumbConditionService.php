<?php
namespace BF13\Component\Breadcrumb;

class  BreadcrumbConditionService implements BreadcrumbConditionServiceInterface
{
    public function evaluate($key, $item): bool
    {
        return true;
    }
}
