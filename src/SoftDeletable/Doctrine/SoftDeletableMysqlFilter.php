<?php
namespace BF13\Component\SoftDeletable\Doctrine;

use Doctrine\ORM\Mapping\ClassMetaData;
use Doctrine\ORM\Query\Filter\SQLFilter;
use BF13\Component\SoftDeletable\SoftDeletableInterface;

/**
 *
 * @author FYAMANI
 *
 */
class SoftDeletableMysqlFilter extends SQLFilter
{

    public function addFilterConstraint(ClassMetadata $targetEntity, $targetTableAlias)
    {
        if (! $targetEntity->getReflectionClass()->implementsInterface('BF13\Component\SoftDeletable\SoftDeletableInterface')) {
            return "";
        }

        $date = date("Y-m-d H:i:s");
        
        return sprintf("%s.deletedAt > '%s' OR %s.deletedAt IS NULL", $targetTableAlias, $date, $targetTableAlias);
    }
}
