<?php

/*
 * Fichier généré
 * Ne pas modifier !
 */
namespace BF13\Component\PageFilter;

use BF13\Component\PageFilter\Interfaces\PageFilterInterface;
use BF13\Component\SessionStorage\SessionStorage;

/**
 */
class PageFilter implements PageFilterInterface
{

    protected $SessionStorage;

    public function __construct(SessionStorage $bf_infra_SessionStorage)
    {
        $this->SessionStorage = $bf_infra_SessionStorage;
    }

    public function getFilter($route)
    {
        $key = md5($route);

        return $this->SessionStorage->get($key);
    }

    public function setFilter($route, $filterData)
    {
        $key = md5($route);

        $this->SessionStorage->set($key, $filterData);
    }

    public function clearFilter($route)
    {
        $key = md5($route);

        $this->SessionStorage->remove($key);
    }
}