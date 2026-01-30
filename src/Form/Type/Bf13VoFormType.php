<?php
namespace BF13\Component\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\DataMapperInterface;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class Bf13VoFormType extends AbstractType implements DataMapperInterface
{

    protected $options;

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $this->options = $options;

        $form = clone $this;

        $builder->setDataMapper($form);
    }

    public function mapDataToForms($data, $forms): void
    {
        $forms = iterator_to_array($forms);

        foreach (array_keys($forms) as $key) {
            $field = sprintf('get%s', $this->snakeToCamel($key));

            if (! is_null($data)) {
                $forms[$key]->setData($data->$field());
            }
        }
    }

    public function mapFormsToData($forms, &$data): void
    {
        $forms = iterator_to_array($forms);

        if (is_null($data)) {
            $values = [];
        } else {

            $values = $data->toArray();
        }

        foreach ($forms as $key => $value) {
            $values[$key] = $value->getData();
        }

        $class = $this->options['data_class'];

        $data = new $class($values);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(array(
            'invalid_message' => 'The selected file does not exist',
            'empty_data' => null
        ));
    }

    public function getParent(): ?string
    {
        return 'BF13\Component\Form\Type\Bf13FormType';
    }

    protected function snakeToCamel($str = ''): string
    {
        $arr = array_map(function ($item) {

            return ucfirst($item);
        }, explode('_', $str));

        return implode('', $arr);
    }
}
