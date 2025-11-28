<?php
namespace BF13\Component\Datagrid\Action;

class GlobalActionCollection extends ActionCollection
{
    protected $collection = [];

    protected $groupNames = [];

    public function addAction()
    {
        $action = new GlobalAction();

        $this->collection[] = $action;

        return $action;
    }

    public function addGroupAction($groupName)
    {
        if (! isset($this->groupNames[$groupName]))
        {
            $action = new GlobalGroupActionCollection($groupName);

            $nextId = sizeOf($this->collection);

            $this->collection[$nextId] = $action;

            $this->groupNames[$groupName] = $nextId;

        } else {

            $action = $this->collection[$this->groupNames[$groupName]];

        }

        return $action;
    }
}
