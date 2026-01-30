<?php
namespace BF13\Component\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormTypeInterface;
use BF13\Component\Form\Mapping\FormMetaData;
use Symfony\Component\OptionsResolver\OptionsResolver;
use BF13\Component\Form\Exception\FormException;

/**
 * Construction du formulaire à partir des métadonnées
 *
 * @author FYAMANI
 *
 */
class Bf13FormType extends AbstractType implements FormTypeInterface
{

    protected $metaData;

    protected $translatable;

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if (! isset($options['metadata'])) {

            throw new FormException('The "metadata" key is undefined !');
        }

        $this->buildFormMetaData($builder, $options);
    }

    protected function buildFormMetaData($builder, $options)
    {
        $metadata = [];

        if (isset($options['extra'])) {
            $metadata = $options['extra']['metadata'];
        }

        $this->translatable = $options['translatable'];

        $this->metaData = new FormMetaData(null, $metadata);

        $this->metaData->configure($options['metadata']);

        $this->addFields($builder, $options);
    }

    protected function addFields($builder, $options): void
    {
        foreach ($this->metaData->getFields() as $fieldname => $params) {

            $type = $params['widget'];

            $fieldOptions = $params['options'];

            if (array_key_exists('disabled', $options)) {

                if (true === $options['disabled']) {
                    $fieldOptions['disabled'] = 'disabled';
                }

                if (is_array($options['disabled']) && in_array($fieldname, $options['disabled'])) {
                    $fieldOptions['disabled'] = 'disabled';
                }
            }

            $transformer = null;
            $transformer_options = null;

            if (is_array($fieldOptions) && array_key_exists('data_transformer', $fieldOptions)) {

                $transformer = $fieldOptions['data_transformer'];
                $transformer_options = array_key_exists('data_option_transformer', $fieldOptions) ? $fieldOptions['data_option_transformer'] : array();

                unset($fieldOptions['data_transformer'], $fieldOptions['data_option_transformer']);
            }
            $field = $builder->create($fieldname, $type, $fieldOptions);
            if (! is_null($transformer) && ! is_null($transformer_options)) {

                $transformer = new $transformer(array_merge($fieldOptions, $transformer_options));

                $field->addModelTransformer($transformer);
            }

            $builder->add($field);
        }
    }

    /**
     *
     * {@inheritdoc}
     *
     */
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(array(
            'metadata' => null,
            'extra' => null,
            'translatable' => false
        ));
    }
}
