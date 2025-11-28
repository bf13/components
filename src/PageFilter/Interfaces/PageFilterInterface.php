<?php

/**
 * Fichier généré
 * Ne pas modifier !
 * Application: PageFilter
 */

namespace BF13\Component\PageFilter\Interfaces;

use BF13\Component\SessionStorage\SessionStorage;

interface PageFilterInterface
{

    /**
     * constructor
     */
    public function __construct(SessionStorage $sessionStorage);

    /**
     * desc
     */
    public function setFilter($route, $filterData);

    public function getFilter($route);

    public function clearFilter($route);

}