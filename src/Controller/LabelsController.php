<?php //src/Controller/LabelsController.php

namespace App\Controller;

use Cake\Controller\Controller;
use PHPStan\PhpDocParser\Ast\Type\NullableTypeNode;

class LabelsController extends AppController{

    public function index(){
        //find() va servire a récuperer les lig,ne de Labels
        $list = $this->Labels->find();

        //on oublie pas le compact
        $this->set(compact('list'));
    }
    //page d'ajout 'un nouveau label
    public function new(){
        //on cree une entité de categorie vide 
        $new = $this->Labels->newEmptyEntity();

        if($this->request->is('post')){

        //on place les donnée dans l'entité vide 
        $new = $this->Labels->patchEntity($new, $this->request->getData());

        //si la sauvegarde ce passe bien 
        if($this->Labels->save($new)):

        //on créé un mess de confirmation 

        $this->Flash->success('Label enregistrée');

        //on redirige
        return $this->redirect(['controller' => 'Labels', 'action' => 'index']);

        //sinon
        else : $this->Flash->error('Sauvegarde imposssible');

        //on créé un mess d'erreur
        endif;

        //fin du test formulaire
        }

        //on transmet l'entité a la vue
        $this->set(compact('new'));
    }
    public function delete($id = null){
        $this ->request->allowMethod(['post','delete']);

        //on charge l'entité souhaité
        $Label = $this->Labels->get($id);
    
    }
}