<?php

/*
 * Fichier généré
 * Ne pas modifier !
 */

namespace BF13\Component\SessionStorage;

use BF13\Component\SessionStorage\Interfaces\SessionStorageInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 */
class SessionStorage implements SessionStorageInterface
{
    public function __construct(RequestStack $requestStack)
    {
        $this->session = $requestStack->getSession();
    }

    public function set($key, $value)
    {
        $this->session->set($key, $value);
    }

    public function get($key)
    {
        return $this->session->get($key);
    }

    public function remove($key)
    {
        return $this->session->remove($key);
    }
}
