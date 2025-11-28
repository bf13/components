<?php
namespace BF13\Component\SoftDeletable;

/**
 * @author FYAMANI
 *
 */
interface SoftDeletableInterface
{
    /**
     * Set deletedAt
     *
     * @param  \DateTime $deletedAt
     * @return \DateTime
     */
    public function setDeletedAt($deletedAt);
    
    /**
     * Get deletedAt
     *
     * @return \DateTime
     */
    public function getDeletedAt();
}
