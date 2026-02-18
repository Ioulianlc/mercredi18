<?php //src/controller/ElementsController.php

namespace App\Controller;

use Cake\Controller\Controller;
use PHPStan\PhpDocParser\Ast\Type\NullableTypeNode;

class ElementsController extends AppController{
// page de la liste des elements
    public function index(){
        //le find() va nous servir a recupérer les ligne dans elements
        $list = $this->Elements->find();
        //on oublie pas de compacter 
        $this->set(compact(['list']));
    }
//page les infos d'un element indentifié avec son id 
    public function profil($id = null){
        //innitialise une variable $element et lui ajoute le contenu de l'objet de type (Entité element)et qui a l'id $id 
        //get() recupère une seul ligne
        $element = $this->Elements->get($id);

        $this->set(compact('element'));
    }

}