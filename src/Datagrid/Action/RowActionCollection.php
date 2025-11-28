<?php
namespace BF13\Component\Datagrid\Action;

class RowActionCollection extends ActionCollection
{

    protected $collection = [];

    public function addAction($conf = [])
    {
        $action = new RowAction($conf);

        $this->collection[] = $action;

        return $action;
    }

    public function addGroupActions($conf = [])
    {
        $action = new RowGroupActions($conf);

        $this->collection[] = $action;

        return $action;
    }
}