<?php //src/Model/Table/LablesTable.php


namespace App\Model\Table;

use Cake\ORM\Table;

class LabelsTable extends Table{

    public function initialize(array $config): void
    {
        parent::initialize($config);

        //il va faire sa popotte solo pour géré created et modified
        $this->addBehavior('Timestamp');
    }
}