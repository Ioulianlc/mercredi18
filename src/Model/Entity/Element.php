<?php //src/Model/Entity/Element.php 

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Element extends Entity{

    //on va définir les variables modifiable appart l'id
    protected array $_accessible = [
        
        "*" => true,
        "id" => false
    ];
}


