<?php
namespace BF13\Component\Domain;

/**
 *
 * @author FYAMANI
 *
 */
abstract class VoBase extends \ArrayObject implements \ArrayAccess
{

    protected $arrayKeys;

    public function __construct($data = [])
    {
        if (is_null($data)) {
            return;
        }
        foreach ($data as $key => $value) {
            if (! property_exists($this, $key)) {
                $properties = get_class_vars(get_parent_class($this));

                throw new \Exception(sprintf('Bad property. "%s:%s" is undefined ! Allowed: %s', static::class, $key, implode(', ', array_keys($properties))));
            }

            $this->$key = $value;
        }

        $this->arrayKeys = array_keys($data);
    }

    public function toArray()
    {
        $properties = array_keys(get_class_vars(get_parent_class($this)));
        $data = [];
        foreach ($properties as $property) {

            $actionname = sprintf("get%s", $this->snakeToCamel($property));

            $data[$property] = $this->$actionname();
        }

        unset($data['arrayKeys']);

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

    public function offsetSet(mixed $offset, mixed $value): void
    {
        return;
        if (is_null($offset)) {
            $this->arrayKeys[] = $value;
        } else {
            $this->arrayKeys[$offset] = $value;
        }
    }

    public function offsetExists(mixed $offset): bool
    {
        return in_array($offset, $this->arrayKeys);
    }

    public function offsetUnset(mixed $offset): void
    {
        $flip = array_flip($this->arrayKeys);
        unset($flip[$offset]);

        $this->arrayKeys = array_keys($flip);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return in_array($offset, $this->arrayKeys) ? $this->$offset : null;
    }
}
