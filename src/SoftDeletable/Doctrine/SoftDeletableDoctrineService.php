<?php
namespace BF13\Component\SoftDeletable\Doctrine;

use Doctrine\ORM\Event\PreFlushEventArgs;
use BF13\Component\SoftDeletable\SoftDeletableInterface;

/**
 *
 * @author FYAMANI
 *
 */
class SoftDeletableDoctrineService
{

    public function preFlush(PreFlushEventArgs $event)
    {
        $em = $event->getEntityManager();
        foreach ($em->getUnitOfWork()->getScheduledEntityDeletions() as $object) {
            if ($object instanceof SoftDeletableInterface) {
//                 if ($object->getDeletedAt() instanceof \Datetime) {
//                     dump($object->getDeletedAt());exit;
//                     return;
//                 }
                $object->setDeletedAt(new \DateTime());
                $em->merge($object);
                $em->persist($object);
            }
        }
    }
}
