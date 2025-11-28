<?php

namespace BF13\Component\Datagrid\Model;

use BF13\Component\Datagrid\Formatter\DefaultFormatter;

/**
 *
 * @author FYAMANI
 *
 */
class DatagridObject
{

    public $column_headers = array();

    public $column_values = array();

    public $ref;

    public $config;

    public $raw_columns = array();

    public $global_actions = array();

    public $row_actions = array();

    public $default_column;

    protected $formatter = null;

    protected $formatterParams = [];

    protected $layout = [
        'model' => 'datagrid',
        'options' => []
    ];

    public $raw_values = [];

    public function __construct($DatagridSettings)
    {
        $this->config = $DatagridSettings;

        $this->setColumnHeaders($DatagridSettings->getColumns());
    }

    protected function setColumnHeaders($columns)
    {
        $raw_columns = array();

        $labels = array();

        foreach ($columns as $key => $opt) {

            $refname = $opt['ref'];
            if (is_array($refname)) {
                $refname = $refname['name'];
            }

            if (!array_key_exists('hidden', $opt) || true !== $opt['hidden']) {

                if (isset($opt['label']) && '' != trim($opt['label'])) {
                    $label = $opt['label'];
                } else {

                    $label = '' != trim($refname) ? $refname : $key;
                }

                $key = isset($refname) ? $refname : $key;

                $labels[$key] = $label;
            }

            $raw_columns[$refname] = $opt;
        }

        $this->raw_columns = $raw_columns;
        $this->column_headers = $labels;
    }

    public function loadData($values)
    {
        $this->raw_values = $values;

        return $this->bind($values, true);
    }

    public function updateConfig($config)
    {
        if (isset($config['formatter'])) {

            $this->setFormatter($config['formatter']);
        } else {

            $this->setFormatter(new DefaultFormatter);
        }

        if (isset($config['formatterParams'])) {
            $this->setFormatterParams($config['formatterParams']);
        }

        if (isset($config['row_actions'])) {
            $this->setRowActions($config['row_actions']);
        }

        if (isset($config['global_actions'])) {
            $this->setGlobalActions($config['global_actions']);
        }

        if (isset($config['layout'])) {
            $this->setLayout($config['layout']);
        }

        if (isset($config['columns'])) {
            $this->setColumns($config['columns']);
        }

        if (isset($config['default'])) {
            $this->setDefaultColumn($config['default']);
        }
    }

    protected function setDefaultColumn($column)
    {
        $this->default_column = $column;
    }

    public function getDefaultColumn()
    {
        if(! $this->default_column)
        {
            $o = array_keys($this->raw_columns);
            $this->setDefaultColumn(array_pop($o));
        }

        return $this->default_column;
    }

    protected function setColumns($data)
    {
        foreach (array_keys($data) as $key) {
            if ($this->raw_columns[$key]) {
                $this->raw_columns[$key] = array_merge($this->raw_columns[$key], $data[$key]);
            }
        }
    }

    public function bind($values, $format = false)
    {
        $this->column_values = $values;

        if ($format && $this->formatter) {
            $this->formatter->format($this);
        }
    }

    protected function setLayout($layout = [])
    {
        $this->layout = $layout;
    }

    public function getLayout()
    {
        return $this->layout;
    }

    protected function setRowActions($actions)
    {
        $this->row_actions = $actions;
    }

    public function getAllowedActions($row_idx)
    {
        $allowedActions = [];

        foreach ($this->row_actions as $action) {
            if (!$action->getCondition($this->raw_values[$row_idx])) {
                continue;
            }
            $allowedActions[] = $action;
        }

        return $allowedActions;
    }

    protected function setGlobalActions($actions)
    {
        $this->global_actions = $actions;
    }

    public function getRowActions()
    {
        return $this->row_actions;
    }

    public function getGlobalActions()
    {
        return $this->global_actions;
    }

    public function getFormatterParams()
    {
        return $this->formatterParams;
    }

    public function setFormatterParams($formatterParams = [])
    {
        $this->formatterParams = $formatterParams;
    }

    public function setFormatter($formatter)
    {
        $this->formatter = $formatter;
    }
}
