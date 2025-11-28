<?php
namespace BF13\Component\Transformer;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;
use Doctrine\Common\Persistence\ObjectManager;

class MetaOptionTransformer implements DataTransformerInterface
{

    /**
     *
     * @var ObjectManager
     */
    private $option_type;

    /**
     *
     * @param ObjectManager $om
     */
    public function __construct($option_type)
    {
        $this->option_type = $option_type;
    }

    /**
     * Transforms an Option (MetaOption) to an array.
     *
     * @param MetaObject|null $MetaObject
     * @return string
     */
    public function transform($data)
    {
        if (! $data) {

            return null;
        }

        $MetaOption = new $this->option_type($data);

        return $MetaOption;
    }

    /**
     * Transforms an array to an object (MetaObject).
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