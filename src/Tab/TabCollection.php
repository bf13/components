<?php
namespace BF13\Component\Tab;

/**
 *
 * @author FYAMANI
 *
 */
class TabCollection
{
    protected $label;

    protected $tabs = [];

    protected $active_tab;

    public function addTab()
    {
        $tab = new Tab();

        $this->tabs[] = $tab;

        return $tab;
    }

    public function getTabs()
    {
        return $this->tabs;
    }

    public function setActiveTab($id)
    {
        $this->active_tab = $id;
    }

    public function getActiveTab()
    {
        if(is_null($this->active_tab))
        {
            $tab = $this->getTabs()[0];

            $id = $tab->getId();

            $this->setActiveTab($id);
        }

        return $this->active_tab;
    }
}
