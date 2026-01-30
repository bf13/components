<?php
namespace BF13\Component\Profiler;

class Bf13ProfilerDataCollector
{

    protected $data = [
        'datagrids' => [],
        'forms' => [],
        'dql' => [],
    ];

    public function addDataForms($input)
    {
        $default = ['config' => ['name' => 'undefined', 'path' => null], 'data' => '', 'options' => []];

        $this->data['forms'][] = array_merge($default, $input);
    }

    public function addDataDatagrids($input)
    {
        $default = ['config' => '', 'data' => ''];

        $this->data['datagrids'][] = array_merge($default, $input);
    }

    public function addDQL($input)
    {
        $this->data['dql'][] = $input;
    }

    public function getData()
    {
        return $this->data;
    }
}
