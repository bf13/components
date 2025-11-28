<?php
namespace BF13\Component\Storage\DoctrineUnit;

use Doctrine\ORM\EntityRepository;

use BF13\Component\Storage\StorageRepositoryInterface;

class Repository extends EntityRepository implements StorageRepositoryInterface
{
    protected $_querizer;

    protected $from;

    protected $columns = array();

    protected $conditions = array('_self' => array('items' => array('id' => 'id = :id')));

    protected $joins = array();
    
    protected $create_entity_default_values = [];
    
    protected $create_entity_required_attributes;
    
    
    /**
     * (non-PHPdoc)
     * @see \BF13\Component\Storage\StorageRepositoryInterface::getDefaultSchema()
     */
    public function getDefaultSchema()
    {
        if (is_null($this->from)) {

            $alias = substr(substr(strtolower($this->_entityName), strrpos($this->_entityName, '\\') + 1), 0, 1);

            $this->from = array($this->_entityName, $alias);
        }

        return array('from' => $this->from, 'columns' => $this->columns, 'conditions' => $this->conditions, 'joins' => $this->joins);
    }

    public function createEntity($data)
    {
        $class_name = $this->getClassName();

        $item = new $class_name;

        return $item;
    }

    public function setQuerizer($querizer)
    {
        $this->_querizer = $querizer;
    }
    
    protected function prepareData($input_data)
    {
        $all = array_merge($this->create_entity_default_values, $input_data);
        
        if($this->create_entity_required_attributes)
        {
            $this->validateData($all);
        }
        
        return $all;
    }
    
    protected function validateData($data)
    {
        $attributes = array_merge(array_keys($this->create_entity_default_values), $this->create_entity_required_attributes);
        $res = array_diff(array_keys($data), $attributes);
        
        if( sizeOf($res) >0)
        {
            throw new \Exception(sprintf("Unexpected keys (%s) !\r\nExpected keys: %s", implode(',' , $res), implode(',', $attributes)));
        }
        
        $res = array_intersect($this->create_entity_required_attributes, array_keys($data));
        
        if( sizeOf($res) < sizeOf($this->create_entity_required_attributes))
        {
            $missing = array_diff($this->create_entity_required_attributes, $res);
            throw new \Exception(sprintf("Missing some required keys (%s) !\r\nrequired keys: %s", implode(',', $missing), implode(', ', $this->create_entity_required_attributes)));
        }
    }
}
