<?php

namespace BF13\Component\ValueList\Entity;

use Doctrine\ORM\Mapping as ORM;
use BF13\Component\Storage\DoctrineUnit\Mapping as BF13;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ValueListRepository::class)]
#[ORM\Table(name: 'valuelist')]
#[BF13\DQL(path: __DIR__ . '/ValueList.dql.yaml')]
class ValueList
{
    #[ORM\Column(type: "integer"), ORM\Id, ORM\GeneratedValue]
    protected $id;

    #[Assert\Length(min: 10)]
    #[ORM\Column(nullable: false, unique: false, type: "string", length: 255)]
    protected $vlkey;

    #[ORM\Column(nullable: false, unique: false, type: "json")]
    protected $data;

    public function getId():int
    {
        return $this->id;
    }

    public function getVlkey():string
    {
        return $this->vlkey;
    }


    public function setVlkey(string $vlkey):void
    {
        $this->vlkey = $vlkey;
    }


    public function getData():array
    {
        return $this->data;
    }


    public function setData(array $data):void
    {
        $this->data = $data;
    }
}
