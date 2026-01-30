<?php
namespace BF13\Component\Form\Model;

use Symfony\Component\Validator\Constraints as Assert;

class ValidateAction
{
    #[Assert\IsTrue(message: 'Vous devez cochez la case !')]
    protected $confirm;

    public function getConfirm()
    {
        return $this->confirm;
    }

    public function setConfirm($confirm)
    {
        $this->confirm = $confirm;
    }
}
