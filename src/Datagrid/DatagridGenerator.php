<?php

namespace BF13\Component\Datagrid;

use BF13\BusinessApplicationBundle\Service\Profiler\Bf13ProfilerDataCollector;
use BF13\Component\Datagrid\Formatter\FormatterInterface;
use BF13\Component\Datagrid\Formatter\NullFormatter;
use BF13\Component\Storage\DoctrineUnit\Connector;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Yaml\Yaml;


/**
 * Service de chargement d'une grille de données
 *
 * @author FYAMANI
 *
 */
class DatagridGenerator
{
    protected $DomainRepository;

    protected $kernel;

    protected $formatter;

    protected $data_collector;

    public function __construct(Connector $conn, KernelInterface $kernel, FormatterInterface $formatter = null, Bf13ProfilerDataCollector $data_collector)
    {
        $this->DomainRepository = $conn;

        $this->kernel = $kernel;

        $this->formatter = $formatter;

        $this->data_collector = $data_collector;
    }

    /**
     * Construire une grille de données
     *
     * @return \BF13\Component\Datagrid\DatagridEntity
     */
    public function buildDatagrid(string $model, $data = null, $pager = null, $config = array())
    {
        $path = sprintf('%s/src/Resources/config/datagrid/bf13/%s', $this->kernel->getProjectDir(), $model);

        $yaml = file_get_contents($path);

        $defaultConfig = Yaml::parse($yaml);

        $this->data_collector->addDataDatagrids([
            'config' => ['name' => $defaultConfig['settings']['name'], 'path' => str_replace($this->kernel->getProjectDir() . '/', '', $path)],
            'data' => [
                'default' => $defaultConfig,
                'condition' => (isset($config['condition'])) ? $config['condition'] : [],
                'data' => json_encode($data)
            ]
        ]);
        //list($bundle, $class) = explode(':', $model);

        $class_section = explode('/', $defaultConfig['settings']['source']);

        $class = end($class_section);

        $class = sprintf('App\Datagrid\%s', $class);

        if ($class && class_exists($class)) {

            $Grid = new $class($defaultConfig);
        } else {

            $Grid = new DatagridContainer($defaultConfig);
        }

        if (isset($config['settings']) && isset($config['settings']['type'])) {
            $type = $config['settings']['type'];
        } else {
            $type = array_key_exists('type', $defaultConfig['settings']) ? $defaultConfig['settings']['type'] : 'entity';
        }

        $datagrid_model = sprintf('BF13\Component\Datagrid\Model\Datagrid%s', ucfirst($type));

        switch ($type) {
            case 'object':
            case 'entity':
            case 'xml':
                break;

            default:

                if (!class_exists($type)) {
                    throw new \Exception(sprintf('Unknow datagrid type "%s"', $type));
                }

                $datagrid_model = $type;
        }

        $datagrid = new $datagrid_model($Grid, $this->kernel);

        if (isset($this->formatter[$type])) {
            $datagrid->setFormatter($this->formatter[$type]);
        }

        if (sizeOf($config)) {
            $datagrid->updateConfig($config);
        }

        if ($data) {
            $datagrid->loadData($data, $pager, $config);
        }

        return $datagrid;
    }

    protected function getNamespaceBundle($bundle)
    {
        return $this->kernel->getBundle($bundle)->getNamespace();
    }
}
