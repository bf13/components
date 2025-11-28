<?php

/**
 * Fichier généré
 * Ne pas modifier !
 * Application: SessionStorage
 */

namespace BF13\Component\SessionStorage\Interfaces;

use Symfony\Component\HttpFoundation\RequestStack;

interface SessionStorageInterface
{

    /**
     * constructor
     */
    public function __construct(RequestStack $requestStack);

    public function get($key);

    public function set($key, $value);

    public function remove($key);

}