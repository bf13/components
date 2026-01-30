<?php
namespace BF13\Component\Datagrid\Action;

use ArrayAccess;
use Iterator;

class ActionCollection implements Iterator, ArrayAccess
{

    protected $collection = [];

    public function rewind(): void
    {
        reset($this->collection);
    }

    public function current(): mixed
    {
        $var = current($this->collection);
        return $var;
    }

    public function key(): int|string|null
    {
        $var = key($this->collection);
        return $var;
    }

    public function next(): void
    {
        next($this->collection);
    }

    public function valid(): bool
    {
        $key = key($this->collection);
        $var = ($key !== NULL && $key !== FALSE);
        return $var;
    }

    public function offsetSet($offset, $value): void {
        if (is_null($offset)) {
            $this->collection[] = $value;
        } else {
            $this->collection[$offset] = $value;
        }
    }

    public function offsetExists($offset): bool {
        return isset($this->collection[$offset]);
    }

    public function offsetUnset($offset): void {
        unset($this->collection[$offset]);
    }

    public function offsetGet($offset): mixed {
        return isset($this->collection[$offset]) ? $this->collection[$offset] : null;
    }}
