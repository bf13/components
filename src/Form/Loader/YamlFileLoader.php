<?php
namespace BF13\Component\Form\Loader;

use BF13\Component\Form\Mapping\FormMetaData;
use BF13\Component\Form\Exception\FormException;
use Symfony\Component\Yaml\Yaml;

class YamlFileLoader implements LoaderInterface
{

    protected $file;

    public function loadFormMetadata($file)
    {
        if (! is_file($file)) {

            throw new FormException(sprintf('Fichier "%s" introuvable !', $file));
        }

        try {

            $data = file_get_contents($file);

            $data = Yaml::parse($data);

            return $data;
        } catch (\Exception $e) {

            throw new FormException(sprintf('Ficher "%s" illisible !', $file));
        }

        $this->setMetaData($formMetaData, $data['metadata']);

        return true;
    }

    protected function setMetaData($formMetaData, $data)
    {
        if ($extended = $formMetaData->getExtended()) {
            $data['extends'] = $extended;
        }

        $data = $this->checkInheritance($data);

        $formMetaData->configure($data);
    }

    /**
     * héritage de formulaire
     *
     * @param unknown_type $value
     */
    protected function checkInheritance($data)
    {
        if (! array_key_exists('extends', $data)) {

            return $data;
        }

        $parent_file = $data['extends'];

        if (! file_exists($parent_file)) {
            throw new \Exception(sprintf('File "%s" not found !', $parent_file));
        }

        $parentdata = file_get_contents($parent_file);

        $parent_values = Yaml::parse($parentdata);

        $parent_values = $parent_values['metadata'];

        foreach ($parent_values['fields'] as $key => $field) {

            foreach ($field['widget'] as $attr_name => $attr_value) {

                if (! array_key_exists($key, $data['fields'])) {

                    continue;
                }

                if ('subform' === $attr_name) {

                    $field['widget']['subform'] = $this->mergeSubformData($data['fields'][$key]['widget']['subform'], $field['widget']['subform']);

                    continue;
                }

                if (array_key_exists($attr_name, $data['fields'][$key]['widget'])) {

                    unset($parent_values['fields'][$key]['widget'][$attr_name]);
                }
            }

            $data['fields'][$key] = $field;
        }

        unset($data['extends']);

        return $data;
    }

    protected function mergeSubformData($data, $parentfield)
    {
        foreach ($parentfield['metadata']['fields'] as $key => $property) {

            if (! isset($data['metadata']['fields'][$key])) {
                $data['metadata']['fields'][$key] = $property;

                continue;
            }

            foreach ($property['widget'] as $p => $v) {

                $data['metadata']['fields'][$key]['widget'][$p] = array_merge($v, $data['metadata']['fields'][$key]['widget'][$p]);
            }
        }

        return $data;
    }
}
