<?php
namespace BF13\Component\Form\Type;

use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\Form\Exception\TransformationFailedException;
use Doctrine\ORM\EntityManagerInterface;

class TranslatableTransformer implements DataTransformerInterface
{

    private $entityManager;

    public function __construct($data)
    {}

    /**
     * Transforms an object (issue) to a string (number).
     */
    public function transform($issue)
    {
        if (null === $issue) {
            return '';
        }

        return $issue['fr'];
    }

    /**
     * Transforms a string (number) to an object (issue).
     *
     * @param string $issueNumber
     * @throws TransformationFailedException if object (issue) is not found.
     */
    public function reverseTransform($issueNumber)
    {
        // no issue number? It's optional, so that's ok
        if (! $issueNumber) {
            return null;
        }

        // $issue = $this->entityManager->getRepository(Issue::class)->
        // // query for the issue with this id
        // find($issueNumber);

        // if (null === $issue) {
        // // causes a validation error
        // // this message is not shown to the user
        // // see the invalid_message option
        // throw new TransformationFailedException(sprintf('An issue with number "%s" does not exist!', $issueNumber));
        // }

        // return $issue;
    }
}