<?php
namespace BF13\Component\Transformer;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;
use Doctrine\Common\Persistence\ObjectManager;

class ObjectTransformer implements DataTransformerInterface
{

    /**
     *
     * @var ObjectManager
     */
    private $om;

    /**
     *
     * @param ObjectManager $om
     */
    public function __construct($options)
    {
        $this->options = $options;
    }

    /**
     * Transforms an object (MetaObject) to a string (id).
     *
     * @param MetaObject|null $MetaObject
     * @return string
     */
    public function transform($id)
    {
        if (! $id) {

            return null;
        }

        $MetaObject = $this->options['om']->getHandler($this->options['class'])->retrieve($id);

        return $MetaObject;
    }

    /**
     * Transforms a string (id) to an object (MetaObject).
     *
     * @param string $id
     * @return MetaObject null
     * @throws TransformationFailedException if object (MetaObject) is not found.
     */
    public function reverseTransform($MetaObject)
    {
        if (null === $MetaObject) {
            return "";
        }

        return $MetaObject->getId();
    }
}