<?php
namespace BF13\Component\Datagrid\Action;

class GlobalGroupActionCollection extends ActionCollection
{
    protected $collection = [];
    protected $label;

    public function __construct($label = 'undefined')
    {
        $this->label = $label;
    }

    public function getLabel()
    {
        return $this->label;
    }

    public function addAction()
    {
        $action = new GlobalAction();

        $this->collection[] = $action;

        return $action;
    }
}
