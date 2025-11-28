<?php

namespace BF13\Component\Breadcrumb;

use Exception;
use Symfony\Component\Yaml\Yaml;

class Breadcrumb
{
    protected $root_node;

    protected $kernel;

    protected $active_route = null;

    protected $active_menu_root = null;

    protected $roots = null;

    protected $routePath = null;

    protected $data = array();

    protected $BreadcrumbConditionService;

    public function __construct(BreadcrumbConditionServiceInterface $BreadcrumbConditionService, string $settingsFile = "")
    {
        $data = file_get_contents($settingsFile);

        $this->data = Yaml::parse($data);

        $this->BreadcrumbConditionService = $BreadcrumbConditionService;

        $this->buildRoutePath();
    }

    protected function buildRoutePath()
    {
        $data = $this->data;

        $revert = [];

        foreach ($data as $key => $menu) {

            foreach ($menu as $name => $conf) {
                if ($name == '_options') {
                    $revert[$conf['route']] = [
                        'menu' => $key,
                        'node' => $name
                    ];
                    continue;
                }
                foreach ($conf['nodes'] as $node => $data) {

                    if(isset($data['menulink']))
                    {
                        continue;
                    }

                    $revert[$node] = [
                        'menu' => $key,
                        'node' => $name
                    ];
                }
            }
        }

        $this->routePath = $revert;
    }

    public function setActiveRoute($route)
    {
        $this->active_route = $route;
    }

    protected function setActiveRoot()
    {
        $data = $this->data[$this->root_node];

        foreach ($data as $menu_root => $options) {

            if (array_key_exists('default', $options)) {

                $this->active_menu_root = $menu_root;
            }

            if (array_key_exists('nodes', $options)) {

                if (array_key_exists($this->active_route, $options['nodes'])) {
                    $this->active_menu_root = $menu_root;

                    return;
                }

                foreach ($options['nodes'] as $route_alias => $child) {
                    if (array_key_exists('linked', $child)) {

                        foreach ($child['linked'] as $pattern) {

                            if (preg_match("/$pattern/i", $this->active_route, $out)) {
                                $this->active_menu_root = $menu_root;

                                $this->active_route = $route_alias;

                                return;
                            }
                        }
                    }
                }
            }
        }
    }

    protected function parseLinked() {}

    protected function setRoots($root_node)
    {
        if(! isset($this->data[$root_node]))
        {
            throw new Exception(sprintf('Menu "%s" does not exists !', $root_node));
        }

        $data = $this->data[$root_node];

        $roots = array();

        foreach ($data as $key => $item) {

            if($key == "_options")
            {
                continue;
            }

            if (! $this->BreadcrumbConditionService->evaluate($key, $item)) {
                continue;
            }

            $roots[$key] = $item;

            if (isset($this->routePath[$this->active_route]) && $key == $this->routePath[$this->active_route]['node']) {

                $roots[$key]['active'] = true;
            } else {

                $roots[$key]['active'] = false;
            }

            if (array_key_exists('nodes', $item)) {

                $nodes = array_keys($item['nodes']);

                $first = array_shift($nodes);

                $roots[$key]['route'] = $first;

                $roots[$key]['nodes'] = 1 < sizeOf($item['nodes']);
            }

            $this->data[$this->root_node][$key] = $item;
        }

        return $roots;
    }

    public function getActiveRoot()
    {
        if (is_null($this->active_menu_root)) {

            $this->setActiveRoot();
        }

        return $this->active_menu_root;
    }

    public function getRoots($root)
    {
        $roots = $this->setRoots($root);
        // $roots = $this->data[$root];
        unset($roots['_options']);
        return $roots;
    }

    public function getRootName($root = null)
    {
        if (is_null($root)) {

            $root = $this->getActiveRoot();
        }

        if (is_null($root)) {
            return;
        }

        return $this->data[$this->root_node][$root]['label'];
    }

    public function getRootIcon($root = null)
    {
        if (is_null($root)) {

            $root = $this->getActiveRoot();
        }

        return $this->data[$this->root_node][$root]['icon'];
    }

    public function getChilds($root = null)
    {
        if (is_null($root)) {

            $root = $this->getActiveRoot();
        }

        if (is_null($root)) {
            return array();
        }

        $nodes = $this->data[$this->root_node][$root]['nodes'];

        $data = array();

        $defaults = array(
            'label' => 'unknow',
            'active' => false,
            'target' => 'page',
            'hidden' => false,
        );

        foreach ($nodes as $route => $child) {

            $defaults['active'] = ($this->active_route == $route && ! isset($child['menulink']));

            $data[$child['submenu']][$route] = array_merge($defaults, $child);
        }

            return $data;
    }

    public function getActivePath()
    {
        if (! $root = $this->getActiveRoot()) {
            return;
        }

        $resume = isset($this->roots[$root]['resume']) ? $this->roots[$root]['resume'] : '';

        $path = [];

        $path[] = $this->getRootName();

        $nodes = $this->data[$this->root_node][$root]['nodes'];

        foreach ($nodes as $route => $child) {

            if ($this->active_route == $route) {

                $icon = isset($child['icon']) ? $child['icon'] : 'icon-caret-right';

                $path[] = $child['label'];
                // $path[] = array_merge($child, array('icon' => $icon, 'last' => true));

                return $path;
            }
        }
    }

    public function getActiveSearchPath()
    {
        $root = $this->getActiveRoot();

        $resume = isset($this->roots[$root]['resume']) ? $this->roots[$root]['resume'] : '';

        $label_root = $this->getRootName();

        $path = array();

        $nodes = $this->data[$this->root_node][$root]['nodes'];

        foreach ($nodes as $route => $child) {

            if ($this->active_route == $route && isset($child['search'])) {

                return $child['search'];
            }
        }
    }

    public function getRaw()
    {
        return $this->data;
    }
}
