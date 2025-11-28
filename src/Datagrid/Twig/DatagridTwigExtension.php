<?php
namespace BF13\Component\Datagrid\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use BF13\Component\Datagrid\Action\RowGroupActions;
use Twig\TwigFunction;

/**
 *
 * usage:
 * {% if true is same as (object|is_instance_of('ClassName')) %}
 * // do some stuff
 * {% endif %}
 *
 * @author fyam
 *
 */
class DatagridTwigExtension extends AbstractExtension
{

    /**
     *
     * @return array|\Twig_Function[]
     */
    public function getFunctions()
    {
        return [
            new TwigFunction('isRowGroupActions', [
                $this,
                'isRowGroupActions'
            ])
        ];
    }

    /**
     *
     * @param
     *            $object
     * @param
     *            $class
     * @return bool
     */
    public function isRowGroupActions($object): bool
    {
        return $object instanceOf RowGroupActions;
    }
}
