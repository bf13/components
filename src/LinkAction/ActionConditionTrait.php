<?php

/**
 * Fichier généré
 * Ne pas modifier !
 * Service: ProjectActionCondition
 */

namespace BF13\Component\LinkAction;
/**
 *
 */
trait ActionConditionTrait
{
    public function exists($route)
    {
        if (array_key_exists($route, $this->conditions)) {
            return true;
        }

        return false;
    }

    public function getConditionName($route)
    {
        return $this->conditions[$route];
    }
}