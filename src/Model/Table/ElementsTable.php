<?php //src/Model/Table/ElementsTable.php

namespace App\Model\Table;

use Cake\ORM\Table;

class ElementsTable extends Table {

    public function initialize(array $config): void
    {
        parent::initialize($config);

        //il va gere et faire son café comme un grans pour created et modified
        $this->addBehavior('Timestamp');
    }

}