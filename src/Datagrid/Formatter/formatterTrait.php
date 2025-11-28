<?php
namespace BF13\Component\Datagrid\Formatter;

use BF13\Component\Datagrid\Model\DatagridObject;

trait formatterTrait {

        protected $params;

        public function format(DatagridObject $DatagridObject)
        {
            $settings = $DatagridObject->config->getColumns();

            $values = $DatagridObject->column_values;

            $this->params = $DatagridObject->getFormatterParams();

            $new_settings = array();

            foreach($settings as $sett)
            {
                $refname = $sett['ref'];
                if(is_array($refname))
                {
                    $refname = $refname['name'];
                }

                $type = isset($sett['ref']['type']) ? $sett['ref']['type'] : 'default';
                switch($type)
                {
                    case 'MetaRelation':
                    case 'MetaObject':

                        $ref = $refname . '__' . $sett['ref']['attribute'];
                        break;
                    default:
                        $ref = $refname;
                }
                $new_settings[$ref] = $sett;
            }

            foreach ($values as $row_id => $row) {
                $new_data = array();

                foreach ($row as $col => $data) {
                    if(!isset($new_settings[$col]))
                    {
                        continue;
                    }

                    $fieldAction = sprintf('RenderField%s', ucfirst(strtolower($col)));

                    if(method_exists($this, $fieldAction))
                    {
                        $new_data[$col] = $this->$fieldAction($data, $new_settings[$col], $row);

                    } else {

                        $action = 'Render' . ucfirst(strtolower($new_settings[$col]['type']));

                        $new_data[$col] = $this->$action($data, $new_settings[$col], $row);
                    }
                }

                $values[$row_id] = $new_data;
            }

            $DatagridObject->bind($values);
        }

        // protected function RenderFieldLabel($value, $options,$row)
        // {
        //     return (string) sprintf("[%s] %s", $this->Translator->trans($row['type']), $value);
        // }

        protected function RenderString($value, $options)
        {
            return (string) $value;
        }

        protected function RenderDate($value, $options)
        {
            return $value->format('d-m-Y');
        }

        protected function RenderDatetime($value, $options)
        {
            if(is_null($value))
            {
                return '';
            }

            return $value->format('d-m-Y');
        }

        protected function RenderBoolean($value, $options)
        {
            return $value;
        }

        protected function RenderAttribute_entity($value, $options)
        {
            return $value;
        }

        protected function RenderAttribute_object($value, $options)
        {
            if(! $value)
            {
                return;
            }

            return $value;

            return $value->$options['source'];
        }

        protected function RenderValue_list($value, $options)
        {
            return $value;
        }

        protected function makeAttribute2ActionName($var_data)
        {
            $var_data = array_map(function ($item) {
                return ucfirst(strtolower($item));
            }, explode('_', $var_data));

                return implode('', $var_data);
        }
}