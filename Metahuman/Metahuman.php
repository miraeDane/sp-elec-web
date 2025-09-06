<?php 

class Metahuman{

    public $realName;
    public $alias;
    public $ability;
    public $origin; 
    
    
    public function __construct($realName, $alias, $ability, $origin){
        $this->realName = $realName;
        $this->alias = $alias;
        $this->ability = $ability;
        $this->origin = $origin;
       
    }

    public function avengerName(){
        return 'My real name is '. $this->realName .'. But you can call me '. $this->alias . '<br>';
    }

    public function location(){
        return 'I came from' .$this->origin . '<br>';
    }

    public function superPower() {
        return 'My abilities are ' . $this->ability . '<br>';
    }

   
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avengers Profile</title>
</head>
<body>
    
</body>
</html>



