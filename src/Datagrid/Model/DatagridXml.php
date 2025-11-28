<?php
namespace BF13\Component\Datagrid\Model;

/**
 *
 * @author FYAMANI
 *
 */
class DatagridXml extends DatagridObject
{
    public function bind($values, $format = false)
    {
        foreach($values as $v)
            $this->column_values[] = $this->toArray($v);

        if ($format && $this->formatter) {
            $this->formatter->format($this);
        }
    }

    protected function toArray($o)
    {
        return json_decode(json_encode($o), TRUE);
    }
}
