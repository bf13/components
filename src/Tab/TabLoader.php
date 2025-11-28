<?php
namespace BF13\Component\Tab;

use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Yaml\Yaml;

/**
 *
 * @author FYAMANI
 *
 */
class TabLoader
{
    protected $kernel;

    protected $router;

    public function __construct(KernelInterface $kernel, RouterInterface $router)
    {
        $this->kernel = $kernel;

        $this->router = $router;
    }

    public function build($model, $object, $options = [])
    {
        $data = $this->fetchData($model);

        $tabs = new TabCollection();

        foreach($data['data']['PageTabs'] as $tabkey => $tabdata)
        {
            $tabs->addTab()
            ->setName($tabdata['name'])
            ->setId($tabkey)
            ->setUrl($this->generateUrl($tabdata, $object));
        }

        return $tabs;
    }

    protected function generateUrl($tabdata, $object)
    {
        $route = $tabdata['route'];
        $dataparams = isset($tabdata['params']) ? $tabdata['params'] : [];

        $params = [];

        foreach ($dataparams as $key => $value) {

            $call = sprintf('get%s', ucfirst($value));

            $params[$key] = $object->$call();
        }

        $path = $this->router->generate($route, $params);

        return $path;
    }

    protected function fetchData($model)
    {
        $file = '';
        list ($bundle, $dir, $class) = explode(':', $model);

        if (trim($bundle)) {
            $file = sprintf('@%s/Resources/config/def/%s.yml', $bundle, $class);
            $path = $this->kernel->locateResource($file);
        } else {

            $file = sprintf('%s/src/Resources/config/%s/%s.yml', $this->kernel->getProjectDir(), $dir, $class);
            $path = $file;
        }

        if (! file_exists($path)) {
            throw new \Exception(sprintf('File not found "%s" !', $path));
        }

        $yaml = file_get_contents($path);

        $data = Yaml::parse($yaml);

        return $data;
    }
}
