<?php
namespace BF13\Component\ValueList\FormType;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use BF13\Component\ValueList\ValueList;

class ValueListType extends AbstractType
{

    public function __construct(ValueList $valueList)
    {
        $this->valueList = $valueList;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $v = $this->valueList;

        $resolver->setDefaults(array(
            'choices' => function (Options $options) use ($v) {

                $choices = $v->getListValues($options['source']);

                return array_flip($choices);
            },
            'source' => null
        ));
    }

    /**
     *
     * {@inheritdoc}
     *
     */
    public function getParent()
    {
        return 'Symfony\Component\Form\Extension\Core\Type\ChoiceType';
    }

    /**
     *
     * {@inheritdoc}
     *
     */
    public function getName()
    {
        return 'value_list';
    }
}