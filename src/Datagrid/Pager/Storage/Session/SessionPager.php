<?php
namespace BF13\Component\Datagrid\Pager\Storage\Session;

class SessionPager
{
    protected $default_options = array(
        'max_items' => 25,
        'query' => array(),
    );

    protected $name;

    protected $max_items = 5;

    protected $current_page = 1;

    public function __construct($name, $options)
    {
        $this->name = $name;

        $this->max_items = $options['max_items'];

        $this->query = $options['query'];
    }

    public function getName()
    {
        return $this->name;
    }

    public function getQueryString()
    {
        return http_build_query($this->query);
    }

    public function getMaxItems()
    {
        return $this->max_items;
    }

    public function setMaxItems($max)
    {
        $this->max_items = $max;
    }

    public function getCurrentPage()
    {
        return $this->current_page;
    }

    public function setCurrentPage($page = 1)
    {
        $this->current_page = $page;
    }
}