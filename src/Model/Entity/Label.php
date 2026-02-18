<?php //src/Model/Entity/Label.php


namespace App\Model\Entity;

use Cake\ORM\Entity;

class Label extends Entity{

//permet de dire quelle variable sont modifiable ou pas 
    protected array $_accessible = [

        "*"=> true,
        "id"=> false
    ];
}