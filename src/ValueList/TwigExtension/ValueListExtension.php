<?php
namespace BF13\Component\ValueList\TwigExtension;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use BF13\Component\ValueList\ValueList;

class ValueListExtension extends AbstractExtension
{
    public function __construct(protected ValueList $valueListService)
    {
        $this->valueListService = $valueListService;
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('value_list', [$this, 'valueListFilter']),
        ];
    }

    public function valueListFilter($index, $list)
    {
        if (is_null($index)) {

            return $index;
        }

        $valuelist = $this->valueListService->getListValues($list);

        if(!array_key_exists($index, $valuelist))
        {
            return $index;
        }

        return $valuelist[$index];
    }

    public function getName()
    {
        return 'value_list_extension';
    }
}
