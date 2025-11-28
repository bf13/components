<?php
namespace BF13\Component\Datagrid\Action;

class GlobalAction
{

    protected $name;

    protected $action;

    protected $action_redirect_nocontent;

    protected $target;

    protected $html_options;

    protected $target_options = [];

    protected $allowed_targets = [
        'modal',
        'modal-large',
        'inner',
        'redirect',
        'rightmodal'
    ];

    protected $class_icn;

    protected $class_btn;

    protected $condition;

    protected $group;

    protected $enableIcon = false;

    protected $enablePopin = false;

    protected $popinRedirectOnsuccess;

    protected $inHtml = false;

    public function getName()
    {
        return $this->name;
    }

    public function setName($name)
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @return mixed
     */
    public function getGroup()
    {
        return $this->group;
    }

    /**
     * @param mixed $group
     */
    public function setGroup($group)
    {
        $this->group = $group;
    }

    public function getAction($args = array())
    {
        if (is_null($this->action)) {
            return '#';
        }

        $closure = $this->action;

        return $closure($args);
    }

    public function getActionRedirectNoContent($args = array())
    {
        if (is_null($this->action_redirect_nocontent)) {
            return;
        }

        $closure = $this->action_redirect_nocontent;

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

    public function setActionRedirectNoContent($action)
    {
        $this->action_redirect_nocontent = $action;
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
}
