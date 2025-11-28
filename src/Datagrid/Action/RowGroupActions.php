<?php
namespace BF13\Component\Datagrid\Action;

class RowGroupActions
{
    protected $group = [];

    public function addItems($group)
    {
        $this->group = $group;

        foreach($this->group as $item)
        {
            $item->setClassRender($item->getClassIcon(), 'dropdown-item', false);
        }
    }

    public function getItems()
    {
        return $this->group;
    }
}
