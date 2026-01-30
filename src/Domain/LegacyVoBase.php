<?php
namespace BF13\Component\Domain;

/**
 *
 * @author FYAMANI
 *
 */
abstract class LegacyVoBase
{

    public function __construct($data = [])
    {
        if (is_null($data)) {
            return;
        }
        foreach ($data as $key => $value) {
            if (! property_exists($this, $key)) {
                $properties = get_class_vars(get_parent_class($this));

                throw new \Exception(sprintf('Bad property. "%s:%s" is undefined ! Allowed: %s', self::class, $key, implode(', ', array_keys($properties))));
            }

            $this->$key = $value;
        }
    }

    public function toArray()
    {
        $properties = array_keys(get_class_vars(get_parent_class($this)));
        $data = [];
        foreach ($properties as $property) {

            $actionname = sprintf("get%s", $this->snakeToCamel($property));

            $data[$property] = $this->$actionname();
        }

        return $data;
    }

    public function __call($name, $argument)
    {
        $properties = array_keys(get_class_vars(get_parent_class($this)));
        $methods = [];

        foreach ($properties as $property) {
            $actionname = sprintf("get%s", $this->snakeToCamel($property));
            $methods[$actionname] = $property;
            $methods[$property] = $property;
        }

        if (! isset($methods[$name])) {
            throw new \Exception(sprintf('Undefined method "%s" !', $name));
        }

        $property = $methods[$name];

        return $this->$property;
    }

    protected function snakeToCamel($str = '')
    {
        $arr = array_map(function ($item) {

            return ucfirst($item);
        }, explode('_', $str));

            return implode('', $arr);
    }
}
