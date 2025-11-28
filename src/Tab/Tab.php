<?php
namespace BF13\Component\Tab;

/**
 *
 * @author FYAMANI
 *
 */
class Tab
{
    protected $name;
    
    protected $url;
    
    protected $id;
    
    /**
     * @return mixed
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param mixed $id
     */
    public function setId($id)
    {
        $this->id = $id;
        
        return $this;
    }

    public function setName($name)
    {
        $this->name = $name;
        
        return $this;
    }

    public function setUrl($url)
    {
        $this->url = $url;
        
        return $this;
    }
    
    public function getName()
    {
        return $this->name;
    }

    public function getUrl()
    {
        return $this->url;
    }
}
