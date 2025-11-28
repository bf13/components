<?php

namespace BF13\Component\LinkAction;

use BF13\BusinessApplicationBundle\Service\Profiler\Bf13ProfilerDataCollector;
use BF13\Component\Datagrid\Action\GlobalAction;
use Symfony\Component\Yaml\Yaml;
use BF13\Component\Datagrid\Action\GlobalActionCollection;
use BF13\Component\Datagrid\Action\RowActionCollection;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\RouterInterface;

class LinkAction
{
    protected $config = [];
    protected $kernel;
    protected $router;
    protected $data_collector;

    public function __construct(KernelInterface $kernel, RouterInterface $router, Bf13ProfilerDataCollector $data_collector)
    {
        $this->kernel = $kernel;

        $this->router = $router;

        $this->data_collector = $data_collector;
    }

    public function build($model, $config = array())
    {
        if (is_null($model)) {
            return [
                'global_actions' => [],
                'datagrid_actions' => []
            ];
        }
        $this->config = $config;

        $path = sprintf('%s/src/Resources/config/action/bf13/%s', $this->kernel->getProjectDir(), $model);

        if (! file_exists($path)) {
            throw new \Exception(sprintf('File not found "%s" !', $path));
        }

        $yaml = file_get_contents($path);

        $defaultConfig = Yaml::parse($yaml);

        $data = [
            'global_actions' => $this->buildPageActions($defaultConfig['data']['PageActions']),
            'datagrid_actions' => $this->buildDatagridActions($defaultConfig['data']['DatagridActions'])
        ];

        return $data;
    }

    protected function buildDatagridActions($actions)
    {
        $datagridActions = new RowActionCollection();

        foreach ($actions as $action) {
            $DatagridAction = $datagridActions->addAction($action['config']);
            $DatagridActionsParams = [];

            if (isset($this->config['DatagridActionsParams'][$action['route']])) {

                $DatagridActionsParams = $this->config['DatagridActionsParams'][$action['route']];
            }

            $DatagridAction->setName($action['label']);

            if (isset($this->config['action'])) {

                $DatagridAction->setAction($this->config['action']);

            } else {

                $DatagridAction->setAction(function ($item) use ($action, $DatagridActionsParams) {

                    $params = [];
                    foreach ($action['params'] as $key => $value) {
                        if (isset($item[$key])) {
                            $row_value = $item[$key];
                        } else if (isset($DatagridActionsParams[$key])) {
                            $row_value = $DatagridActionsParams[$key];
                        } else {
                            $row_value = null;
                        }

                        $params[$key] = $this->buildParam($value, $row_value);
                    }
                    $path = $this->router->generate($action['route'], $params);

                    return $path;
                });
            }

            if (isset($action['config']['target'])) {
                $DatagridAction->setTarget($action['config']['target'], $action['config']['target_options']);
            }

            if (isset($action['config']['popinOptions']) && isset($action['config']['popinOptions']['redirectOnsuccess'])) {

                $route = $action['config']['popinOptions']['redirectOnsuccess'];
                $paramsdata = [];
                $DatagridAction->setPopinRedirectOnsuccess(function () use ($route, $paramsdata) {

                    $params = [];
                    if (isset($action['params'])) {
                        foreach ($action['params'] as $key => $value) {
                            if (isset($paramsdata[$key])) {
                                $default = $paramsdata[$key];
                            } else {
                                $default = null;
                            }
                            $params[$key] = $this->buildParam($value, $default);
                        }
                    }
                    $path = $this->router->generate($route, $params);

                    return $path;
                });
            }

            if (isset($this->config['ConditionService']) && $this->config['ConditionService']->exists($action['route'])) {
                $class = $this->config['ConditionService'];
                $method = $class->getConditionName($action['route']);
                $params = isset($this->config['ConditionServiceParams']) ? $this->config['ConditionServiceParams'] : [];
                $DatagridAction->setCondition(function ($item) use ($class, $method, $params) {

                    if (is_string($method)) {
                        $method = [$method];
                    }

                    foreach ($method as $m) {
                        if (! $class->$m($item, $params)) {
                            return false;
                        }
                    }

                    return true;
                });
            }
        }

        return $datagridActions;
    }

    protected function buildPageActions($actions)
    {
        $globalActions = new GlobalActionCollection();

        foreach ($actions as $action) {

            $PageActionsParams = [];

            if (isset($this->config['PageActionsParams'][$action['route']])) {

                $PageActionsParams = $this->config['PageActionsParams'][$action['route']];
            }
            if (isset($action['group'])) {
                $GroupAction = $globalActions->addGroupAction($action['group']);

                /**
                 * @var GlobalAction $PageAction
                 */
                $PageAction = $GroupAction->addAction();
            } else {

                $PageAction = $globalActions->addAction();
            }

            if (isset($action['target'])) {
                $PageAction->setTarget($action['target'], $action['target_options']);
            }

            $PageAction->setName($action['label'])->setAction(function () use ($action, $PageActionsParams) {

                $params = [];
                if (isset($action['params'])) {
                    foreach ($action['params'] as $key => $value) {
                        if (isset($PageActionsParams[$key])) {
                            $default = $PageActionsParams[$key];
                        } else {
                            $default = null;
                        }
                        $params[$key] = $this->buildParam($value, $default);
                    }
                }
                $path = $this->router->generate($action['route'], $params);

                return $path;
            });

            if (isset($action['enablePopin'])) {
                $PageAction->enablePopin($action['enablePopin']);
            }

            if (isset($action['popinOptions'])) {
                if (isset($action['popinOptions']['redirectOnsuccess'])) {

                    $route = $action['popinOptions']['redirectOnsuccess'];
                    $paramsdata = [];
                    $PageAction->setPopinRedirectOnsuccess(function () use ($route, $paramsdata) {

                        $params = [];
                        if (isset($action['params'])) {
                            foreach ($action['params'] as $key => $value) {
                                if (isset($paramsdata[$key])) {
                                    $default = $paramsdata[$key];
                                } else {
                                    $default = null;
                                }
                                $params[$key] = $this->buildParam($value, $default);
                            }
                        }
                        $path = $this->router->generate($route, $params);

                        return $path;
                    });
                }
            }

            if (isset($action['render'])) {

                $class_icn = null;
                $enable_icn = false;
                $class_btn = 'btn-default';

                if (isset($action['render']['class_icn'])) {
                    $class_icn = $action['render']['class_icn'];
                    $enable_icn = true;
                }

                if (isset($action['render']['class_btn'])) {
                    $class_btn = $action['render']['class_btn'];
                }

                $PageAction->setClassRender($class_icn, $class_btn, $enable_icn);
            }
        }

        return $globalActions;
    }

    protected function buildParam($value, $default = null)
    {
        $v = $value ? $value : $default;

        if (is_array($v) && isset($v['transform'])) {
            foreach ($v['transform'] as $action => $options) {
                $cmd = sprintf('transform%s', ucfirst($action));
                $v = $this->$cmd($default, $options);
            }
        }

        return $v;
    }

    protected function transformBase64encode($value, $options)
    {
        return base64_encode($value);
    }
}
