<?php
namespace BF13\Component\Datagrid\Action;

class RowAction
{

    protected $name;

    protected $action;

    protected $target;

    protected $html_options;

    protected $target_options = [];

    protected $allowed_targets = [
        'modal',
        'modal-large',
        'inner',
        'redirect'
    ];

    protected $class_icn;

    protected $class_btn;

    protected $condition;

    protected $enableIcon = false;

    protected $enablePopin = false;

    protected $inHtml = false;

    protected $popinRedirectOnsuccess;

    public function __construct($conf = [])
    {
        if (isset($conf['enablePopin'])) {
            $this->enablePopin($conf['enablePopin']);
        }

        if (isset($conf['render'])) {

            $class_icn = null;
            $enable_icn = false;
            $class_btn = 'btn-default';

            if (isset($conf['render']['class_icn'])) {
                $class_icn = $conf['render']['class_icn'];
                $enable_icn = true;
            }

            if (isset($conf['render']['class_btn'])) {
                $class_btn = $conf['render']['class_btn'];
            }

            $this->setClassRender($class_icn, $class_btn, $enable_icn);
        }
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

    public function getAction($args = array())
    {
        $closure = $this->action;

        return $closure($args);
    }

    public function getCondition($args = array())
    {
        $closure = $this->condition;

        if ($closure instanceof \Closure) {
            return $closure($args);
        }

        return true;
    }

    public function setTarget($target = 'redirect', $target_options = [])
    {
        if (! in_array($target, $this->allowed_targets)) {
            $msg = sprintf('Target "%s" does not exists ! Please select one over: %s', $target, implode(', ', $this->allowed_targets));
            throw new \Exception($msg);
        }

        if ($target == 'inner' && ! array_key_exists('container', $target_options)) {
            $msg = sprintf('Please set the "container" attribute for the action "%s"', $this->name);
            throw new \Exception($msg);
        }

        $this->target = $target;

        $this->target_options = $target_options;

        return $this;
    }

    public function setAction($action)
    {
        $this->action = $action;
        return $this;
    }

    public function setCondition($condition)
    {
        $this->condition = $condition;
        return $this;
    }

    public function appendInHtml($html)
    {
        $this->inHtml = $html;
        return $this;
    }

    public function addHtmlOption($html_option, $html_value = null)
    {
        $this->html_options[$html_option] = $html_value;
        return $this;
    }

    public function inHtml()
    {
        return $this->inHtml;
    }

    public function enablePopin($enable = true)
    {
        $this->enablePopin = $enable;
        return $this;
    }

    public function isPopin()
    {
        return $this->enablePopin;
    }

    public function withIcon()
    {
        return $this->enableIcon;
    }

    public function setClassRender($class_icn, $class_btn = 'btn-default', $enable_icn = true)
    {
        $this->class_icn = $class_icn;

        $this->class_btn = $class_btn;

        $this->enableIcon = $enable_icn;

        return $this;
    }

    public function getTarget()
    {
        return $this->target;
    }

    public function getTargetOptions()
    {
        return $this->target_options;
    }

    public function getHtmlOptions()
    {
        return $this->html_options;
    }

    public function getClassIcon()
    {
        return $this->class_icn;
    }

    public function getClassButton()
    {
        return $this->class_btn;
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

    public function setPopinRedirectOnsuccess($callable)
    {
        $this->popinRedirectOnsuccess = $callable;

        return $this;
    }

    public function getPopinRedirectOnsuccess($args = array())
    {
        if (is_null($this->popinRedirectOnsuccess)) {
            return '#';
        }

        $closure = $this->popinRedirectOnsuccess;

        return $closure($args);
    }

}
