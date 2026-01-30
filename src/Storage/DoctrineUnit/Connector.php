<?php

namespace BF13\Component\Storage\DoctrineUnit;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\HttpKernel\KernelInterface;
use BF13\Component\Profiler\Bf13ProfilerDataCollector;
use BF13\Component\Storage\StorageConnectorInterface;
use BF13\Component\Storage\DoctrineUnit\Loader\YamlFileLoader;
use BF13\Component\Storage\DoctrineUnit\Mapping\DQL;
use BF13\Component\Storage\DoctrineUnit\Tools\Inspector;
use ReflectionClass;

/**
 *
 * @author FYAMANI
 *
 */
class Connector implements StorageConnectorInterface
{

    /**
     *
     * @param Kernel $kernel
     */
    public function __construct(protected EntityManagerInterface $em, protected KernelInterface $kernel, protected Inspector $class_inspector, protected Bf13ProfilerDataCollector $data_collector)
    {
        $this->em = $em;

        $this->kernel = $kernel;

        $this->class_inspector = $class_inspector;

        $this->data_collector = $data_collector;
    }

    /**
     * (non-PHPdoc)
     *
     * @see \BF13\Component\Storage\StorageConnectorInterface::getHandler()
     */
    public function getHandler($fqcn)
    {
        $repository = $this->em->getRepository($fqcn);

        $handler = new Handler($repository);

        return $handler;
    }

    /**
     * (non-PHPdoc)
     *
     * @see \BF13\Component\Storage\StorageConnectorInterface::getQuerizer()
     */
    public function getQuerizer($serialname)
    {
        $builder = $this->em->createQueryBuilder();

        $repository = $this->em->getRepository($serialname);

        $querizer = new Querizer($repository, $builder);

        $schema = $this->getSchema($serialname, $repository);

        $querizer->setSchema($schema);

        return $querizer;
    }

    protected function getDql($serialname)
    {
        $reflection = new ReflectionClass(new $serialname);

        $attr = $reflection->getAttributes(DQL::class);

        if (!isset($attr[0])) {
            return;
        }

        $arg = $attr[0]->newInstance();

        return $arg->path;
    }

    protected function getSchema($serialname, $repository, $pattern = 'Resources/config/doctrine/%s.dql.yaml')
    {
        $parts = explode('\\', $serialname);

        $class = array_pop($parts);
        $resourceDir = array_pop($parts);
        $bundle = array_pop($parts);

        $schema = new Schema();

        $file = sprintf($pattern, $class);

        if ($path = $this->getDql($serialname)) {

        } else if (substr($bundle, 0, 1) == '@') {
            $settings_file = sprintf('@%s/%s', $bundle, $file);
            $path = $this->kernel->locateResource($settings_file);
        } else {

            $settings_file = sprintf('%s/src/%s', $this->kernel->getProjectDir(), $file);
            $path = realpath($settings_file);
        }

        try {

            $loader = new YamlFileLoader($path);

            $this->data_collector->addDQL([
                'config' => [
                    'name' => $class,
                    'path' => str_replace($this->kernel->getProjectDir() . '/', '', $path)
                ],
                'data' => $loader
            ]);

            $loader->loadSchemaData($schema);
        } catch (\Exception $e) {

            $Inspected = $this->class_inspector->inspect($repository->getClassName());

            $namespace = $repository->getClassName();

            $section = explode('\\', $namespace);

            $alias = strtolower(substr(end($section), 0, 1));

            $properties = array();

            foreach ($Inspected->getProperties() as $p) {
                $properties[$p->getName()] = array(
                    'field' => $alias . '.' . $p->getName()
                );
            }

            $schema->setName($namespace);

            $schema->setAlias($alias);

            $schema->setProperties($properties);

            $schema->setConditions(array());
        }

        return $schema;
    }

    public function getRepository($fqcn)
    {
        $querizer = $this->getQuerizer($fqcn);

        $repository = $this->em->getRepository($fqcn);

        $repository->setQuerizer($querizer);

        return $repository;
    }

    /**
     * (non-PHPdoc)
     *
     * @see \BF13\Component\Storage\StorageRepositoryInterface::store()
     */
    public function store($item, $autoflush = true)
    {
        if (is_array($item)) {
            foreach ($item as $i) {
                $this->store($i, false);
            }

            if ($autoflush) {
                $this->flush();
            }

            return;
        }

        $this->em->persist($item);

        if ($autoflush) {
            $this->flush();
        }
    }

    public function flush($detach = null)
    {
        $this->em->flush();

        if ($detach) {
            if (! is_array($detach)) {
                $detach = array(
                    $detach
                );
            }

            foreach ($detach as $entity) {
                $this->em->detach($entity);
            }
        }
    }

    /**
     * (non-PHPdoc)
     *
     * @see \BF13\Component\Storage\StorageRepositoryInterface::delete()
     */
    public function delete($item)
    {
        if (is_array($item)) {
            foreach ($item as $i) {
                $this->delete($i);
            }
        }
        $this->em->remove($item);

        $this->em->flush();
    }

    /**
     * Get the value of em
     */
    public function getEm()
    {
        return $this->em;
    }
}
