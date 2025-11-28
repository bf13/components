<?php
namespace BF13\Component\Datagrid\Pager\Storage\Session;

use App\Component\SessionRegistry\SessionRegistry;

class SessionStorage
{
    public function __construct(protected SessionRegistry $session, protected $default_max_per_page = 5)
    {
        $this->session = $session;

        $this->default_max_per_page = $default_max_per_page;
    }

    public function getPager($route, $q = array())
    {
        $str = $q;

        unset($str['p']);

        $name = 'pager.' . $route . '_'. md5(http_build_query($str));

        $pager = $this->loadPager($name, $q);

        return $pager;
    }

    protected function loadPager($name, $q = array())
    {
        $current = isset($q['p'])? $q['p'] : null;

        unset($q['p']);

        if(! $pager = unserialize($this->session->getKey($name)))
        {
            $pager = new SessionPager($name, array('max_items' => $this->default_max_per_page, 'query' => $q));

            $this->storePager($pager, $q);
        }

        if($current)
        {
            $pager->setCurrentPage($current);

            $this->storePager($pager, $q);
        }

        return $pager;
    }

    public function storePager(SessionPager $pager, $q = array())
    {
        unset($q['p']);

        $this->session->setKey($pager->getName(), serialize($pager));
    }
}
