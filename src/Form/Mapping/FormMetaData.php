<?php
namespace BF13\Component\Form\Mapping;

/**
 * Métadonnées d'un formulaire
 *
 * @author bitnami
 *
 */
class FormMetaData
{

    protected $name;

    protected $multiple;

    protected $options = array();

    protected $extended_metadata = array();

    protected $dataTransformer;

    protected $dataClass;

    protected $fields = array();

    protected $validators = array();

    public function __construct($name = null, $extended_metadata = array())
    {
        if (! is_null($name)) {
            $this->setName($name);
        }
        $this->extended_metadata = $extended_metadata;
    }

    public function configure($metadata = array())
    {
        if (array_key_exists('name', $metadata)) {

            $this->setName($metadata['name']);
        }

        if (array_key_exists('multiple', $metadata)) {

            $this->setMultiple($metadata['multiple']);
        }

        if (array_key_exists('options', $metadata)) {

            $this->setOptions($metadata['options']);

            if (array_key_exists('data_class', $metadata['options'])) {

                $this->setDataClass($metadata['options']['data_class']);
            }
        }

        if (array_key_exists('fields', $metadata)) {
            $metadata['fields'] = $this->updateSettingFields($metadata['fields']);

            $fields = array();
            foreach ($metadata['fields'] as $field => $meta_field) {

                if (! array_key_exists('widget', $meta_field)) {

                    continue;
                }

                $widget = key($meta_field['widget']);
                $options = $meta_field['widget'][$widget];

                $fields[$field] = [
                    'widget' => $widget,
                    'options' => $options
                ];
            }

            $this->setFields($fields);
        }
    }

    public function getSubForms()
    {
        return [];
    }

    public function getExtended()
    {
        return isset($this->extended_metadata['extends']) ? $this->extended_metadata['extends'] : false;
    }

    public function getName()
    {
        return $this->name;
    }

    public function setName($name)
    {
        $this->name = $name;
        return $this;
    }

    public function getOptions()
    {
        return $this->options;
    }

    public function setOptions($options)
    {
        $this->options = $options;
        return $this;
    }

    public function getDataTransformer()
    {
        return $this->dataTransformer;
    }

    public function setDataTransformer($dataTransformer)
    {
        $this->dataTransformer = $dataTransformer;
        return $this;
    }

    public function getFields()
    {
        return $this->fields;
    }

    public function setFields($fields)
    {
        $this->fields = $fields;

        return $this;
    }

    protected function updateSettingFields($fields)
    {
        if ($this->extended_metadata && array_key_exists('fields', $this->extended_metadata)) {

            $fields = $this->updateRecursiveFields($fields, $this->extended_metadata['fields']);
        }

        return $fields;
    }

    protected function updateRecursiveFields($fields, $extended_fields)
    {
        foreach ($extended_fields as $f => $extended_field) {
            if (! isset($fields[$f])) {
                throw new \Exception(sprintf('Unexpected field "%s"', $f));
            }

            foreach ($extended_field as $attr => $values) {
                switch ($attr) {
                    case 'subform':

                        $fields[$f]['widget'][$attr]['metadata']['fields'] = $this->updateRecursiveFields($fields[$f]['widget']['subform']['metadata']['fields'], $extended_field['subform']['metadata']['fields']);
                        break;

                    default:

                        $fields[$f]['widget'][$attr] = array_merge($fields[$f]['widget'][$attr], $values);
                }
            }
        }

        return $fields;
    }

    public function getValidators()
    {
        return $this->validators;
    }

    public function setValidators($validators)
    {
        $this->validators = $validators;
        return $this;
    }

    public function getDataClass()
    {
        return $this->dataClass;
    }

    public function setDataClass($dataClass)
    {
        $this->dataClass = $dataClass;
        return $this;
    }

    public function getMultiple()
    {
        return $this->multiple;
    }

    public function isMultiple()
    {
        return is_array($this->multiple);
    }

    public function setMultiple($multiple)
    {
        $this->multiple = $multiple;
        return $this;
    }

    public function toArray()
    {
        return [
            'metadata' => [
                'fields' => $this->getFields()
            ]
        ];
    }
}
