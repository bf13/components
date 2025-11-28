<?php
namespace BF13\Component\SoftDeletable;

/**
 * @author FYAMANI
 *
 */
class SoftDeletable implements SoftDeletableInterface
{
    /**
     * @var datetime $deletedAt
     *
     */
    private $deletedAt;
    /**
     * Set deletedAt
     *
     * @param  \DateTime $deletedAt
     * @return SoftDeletable
     */
    public function setDeletedAt($deletedAt)
    {
        $this->deletedAt = $deletedAt;
        return $this;
    }
    /**
     * Get deletedAt
     *
     * @return \DateTime
     */
    public function getDeletedAt()
    {
        return $this->deletedAt;
    }
}
