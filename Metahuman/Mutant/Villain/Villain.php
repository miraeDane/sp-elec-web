<?php

namespace Metahuman\Mutant\Villain;
use Metahuman;

class Villain extends Metahuman{

    public $motive;
    public function __construct($realName, $alias, $ability, $origin, $motive){
        parent::__construct($realName, $alias, $ability, $origin);
        $this->motive = $motive;
        
    }

    public function genetic(){
        return 'My DNA is Mutant' . '<br>'; 
    }
    public function motivation(){
        return 'I hate Avengers because ' .$this->motive . '<br>.';
    }
}

