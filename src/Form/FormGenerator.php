<?php
namespace BF13\Component\Form;

use BF13\Component\Form\Exception\FormException;
use BF13\BusinessApplicationBundle\Domain\VoBase;
use BF13\BusinessApplicationBundle\Domain\LegacyVoBase;
use BF13\Component\Form\Loader\NamespaceResolver;
use BF13\Component\Profiler\Bf13ProfilerDataCollector;
use BF13\Component\Form\Loader\YamlFileLoader;

use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpKernel\KernelInterface;

/**
 *
 * Générateur de formulaire à partir d'un fichier de définition
 *
 * - support des sous formulaires
 *
 * @author FYAMANI
 *
 */
class FormGenerator
{
    protected $formFactory;

    public function __construct(FormFactoryInterface $formFactory = null, protected YamlFileLoader $loader_class, protected KernelInterface $kernel, protected Bf13ProfilerDataCollector $data_collector, protected NamespaceResolver $NamespaceResolver)
    {
        $this->formFactory = $formFactory;

        $this->loader_class = $loader_class;

        $this->kernel = $kernel;

        $this->data_collector = $data_collector;

        $this->NamespaceResolver = $NamespaceResolver;
    }

    /**
     * Charge les métadonnées et les passer au formulaire
     *
     * @param unknown_type $file
     * @param unknown_type $format
     *
     * @return Symfony\Component\Form\FormBuilder
     */
    public function buildForm($model, $data = array(), $options = array())
    {
        if($model[0] == '@') {

            $file = $this->kernel->locateResource($model);

        } else if (strpos($model, ':')) {

            list($ns, $path) = explode(':', $model);

            $file = $this->NamespaceResolver->getPathFromNamespace($ns);

            $file .= $path;

        } else {

            $file = sprintf('%s/src/Resources/config/form/bf13/%s', $this->kernel->getProjectDir(), $model);
        }

        // if (isset($options['metadata']['extends'])) {
        //     list ($bundle, $dir, $filename) = explode(':', $options['metadata']['extends']);

        //     $res = sprintf('@%s/Resources/config/%s/%s.form.yml', $bundle, $dir, $filename);

        //     $options['metadata']['extends'] = $this->kernel->locateResource($res);
        // }

        $event_listener = [];

        if (isset($options['event_listener'])) {
            $event_listener = $options['event_listener'];

            unset($options['event_listener']);
        }

        if (! $metadata_options = $this->loadMetaData($file)) {

            throw new FormException('Métadonnées incorrecte !');
        }

        if (sizeOf($options) > 0) {
            $metadata_options = $this->mergeFormOptions($metadata_options, $options);

            if (isset($options['csrf_protection'])) {

                $metadata_options['csrf_protection'] = $options['csrf_protection'];
            }

            if (isset($options['validation_groups'])) {

                $metadata_options['validation_groups'] = $options['validation_groups'];
            }
        }

        $this->data_collector->addDataForms([
            'config' => [
                'name' => $model,
                'path' => str_replace($this->kernel->getProjectDir() . '/', '', $file)
            ],
            'data' => isset($metadata_options) ? $this->inspectObjectUnserializable($metadata_options) : []
        ]);

        $formtype = ($data instanceof VoBase || $data instanceof LegacyVoBase) ? Type\Bf13VoFormType::class : Type\Bf13FormType::class;

        $prefix = null;
        if (isset($metadata_options['prefix'])) {

            $prefix = $metadata_options['prefix'];
            unset($metadata_options['prefix']);
        } else {

            $str = explode('\\', $formtype);

            if (preg_match('~([^\\\\]+?)(type)?$~i', $formtype, $matches)) {
                $prefix = strtolower(preg_replace(array(
                    '/([A-Z]+)([A-Z][a-z])/',
                    '/([a-z\d])([A-Z])/'
                ), array(
                    '\\1_\\2',
                    '\\1_\\2'
                ), $matches[1]));
            }
            ;
        }

        $formBuilder = $this->formFactory->createNamedBuilder($prefix, $formtype, $data, $metadata_options);

        foreach ($event_listener as $event) {
            $formBuilder->addEventListener($event[0], $event[1]);
        }

        if (isset($options['method'])) {

            $formBuilder->setMethod($options['method']);
        }

        return $formBuilder->getForm();
    }

    protected function mergeFormOptions($array, $override)
    {
        if (isset($override['metadata']['extends'])) {
            // $extends = $this->loadMetaData($override['metadata']['extends']);
            // $extended = $this->extendForm($array['metadata'], $extends['metadata']);
        }
        if (isset($override['metadata']['fields'])) {
            $array = $this->mergeFormField($array, $override);
        }

        return $array;
    }

    protected function extendForm($data, $override)
    {
        foreach ($override['fields'] as $key => $field) {

            // foreach ($field['widget'] as $attr_name => $attr_value) {

            //     // if (! array_key_exists($key, $data['fields'])) {

            //     // continue;
            //     // }

            //     // if ('BF13\Component\Form\Type\Bf13VoFormType' === $attr_name) {

            //     // $field['widget'][$attr_name] = $this->mergeFormField($data['fields'][$key]['widget'][$attr_name], $field['widget'][$attr_name]);

            //     // continue;
            //     // }

            //     // if (array_key_exists($attr_name, $data['fields'][$key]['widget'])) {

            //     // unset($override['fields'][$key]['widget'][$attr_name]);
            //     // }
            // }

            $data['fields'][$key] = $field;
        }

        return [
            'metadata' => $data
        ];
    }

    protected function mergeFormField($array, $override)
    {
        if (! isset($array['metadata']['fields'])) {
            throw new FormException(sprintf("%s[metadata][fields] structure error !", $array['metadata']['name']));
        }

        if (! isset($override['metadata']['fields'])) {
            // throw new FormException('Missing $form[metadata][fields] structure !');
        }

        foreach ($array['metadata']['fields'] as $field => $data) {
            if (! isset($data['widget'])) {
                throw new FormException(sprintf("Missing form[metadata][fields][%s][widget] structure !", $field));
            }

            if (! isset($override['metadata']['fields'][$field])) {
                continue;
            }

            $class = key($data['widget']);

            $override_class = key($override['metadata']['fields'][$field]['widget']);

            if ($class != $override_class) {

                $entry_options = $array['metadata']['fields'][$field]['widget'][$class];
                $array['metadata']['fields'][$field] = $override['metadata']['fields'][$field];

                if ($override_class == "BF13\BusinessApplicationBundle\Form\TranslatableText\TranslatableTextType") {
                    $array['metadata']['fields'][$field]['widget'][$override_class]['entry_options'] = $entry_options;
                }

                continue;
            }

            switch ($class) {
                case 'Symfony\Component\Form\Extension\Core\Type\CollectionType':

                    if (! isset($override['metadata']['fields'][$field])) {
                        break;
                    }
                    $subform = $array['metadata']['fields'][$field]['widget'][$class]['entry_options'];
                    $subform_overrided = $override['metadata']['fields'][$field]['widget'][$class]['entry_options'];

                    $data_merged = $this->mergeFormField($subform, $subform_overrided);
                    $array['metadata']['fields'][$field]['widget'][$class]['entry_options'] = $data_merged;

                    break;
                case 'BF13\Component\Form\Type\Bf13FormType':

                    if (! isset($override['metadata']['fields'][$field])) {
                        break;
                    }
                    $subform = $array['metadata']['fields'][$field]['widget'][$class];
                    $subform_overrided = $override['metadata']['fields'][$field]['widget'][$class];

                    $array['metadata']['fields'][$field]['widget'][$class] = $this->mergeFormField($subform, $subform_overrided);

                    break;

                case 'BF13\Component\Form\Type\Bf13VoFormType':

                    if (! isset($override['metadata']['fields'][$field])) {
                        break;
                    }

                    $subform = $array['metadata']['fields'][$field]['widget'][$class];

                    if (isset($override['metadata']['fields'][$field]['widget'][$class]['data_transformer']))
                    {
                        $subform['data_transformer'] = $override['metadata']['fields'][$field]['widget'][$class]['data_transformer'];
                        $subform['data_option_transformer'] = $override['metadata']['fields'][$field]['widget'][$class]['data_option_transformer'];
                    }
                    $subform_overrided = $override['metadata']['fields'][$field]['widget'][$class];

                    $array['metadata']['fields'][$field]['widget'][$class] = $this->mergeFormField($subform, $subform_overrided);

                    break;

                default:
                    if (isset($override['metadata']['fields'][$field])) {
                        $array['metadata']['fields'][$field] = $this->mergeFormFieldOption($field, $array['metadata']['fields'][$field], $override['metadata']['fields'][$field]);
                    }
            }
        }

        return $array;
    }

    protected function mergeFormFieldOption($field, $options, $override)
    {
        if (! isset($options['widget'])) {
            throw new FormException(sprintf("%s[widget] structure error !", $field));
        }

        if (! isset($override['widget'])) {
            throw new FormException(sprintf("%s[widget] structure error !", $field));
        }

        $widgetType = key($options['widget']);
        $widgetTypeOverride = key($override['widget']);

        if ($widgetType === $widgetTypeOverride) {
            $options['widget'][$widgetType] = array_merge($options['widget'][$widgetType], $override['widget'][$widgetType]);
        } else {

            $options['widget'] = $override['widget'];
        }

        return $options;
    }

    protected function loadMetaData($file)
    {
        $loader_class = $this->loader_class;

        $loader = new $loader_class();

        if ($metaDataLoaded = $loader->loadFormMetaData($file)) {

            return $metaDataLoaded;
        }
    }

    protected function inspectObjectUnserializable($data, $offset = null)
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $value = $this->inspectObjectUnserializable($value);
            }

            if (is_object($value)) {
                $value = "{{" . get_class($value) . "}}";
            }

            $data[$key] = $value;
        }

        return $data;
    }
}
