<?php
namespace BF13\Component\Datagrid\Action;

use ArrayAccess;
use Iterator;

class ActionCollection implements Iterator, ArrayAccess
{

    protected $collection = [];

    public function rewind()
    {
        reset($this->collection);
    }

    public function current()
    {
        $var = current($this->collection);
        return $var;
    }

    public function key()
    {
        $var = key($this->collection);
        return $var;
    }

    public function next()
    {
        $var = next($this->collection);
        return $var;
    }

    public function valid()
    {
        $key = key($this->collection);
        $var = ($key !== NULL && $key !== FALSE);
        return $var;
    }

    public function offsetSet($offset, $value) {
        if (is_null($offset)) {
            $this->collection[] = $value;
        } else {
            $this->collection[$offset] = $value;
        }
    }

    public function offsetExists($offset) {
        return isset($this->collection[$offset]);
    }

    public function offsetUnset($offset) {
        unset($this->collection[$offset]);
    }

    public function offsetGet($offset) {
        return isset($this->collection[$offset]) ? $this->collection[$offset] : null;
    }}
