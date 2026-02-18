<?php //template/Labels/ajout.php ?>

<h1>Nouveaut element</h1>

<?= $this->Form->create($new) ?> 

<?=  $this->Form->control('tags') ?>

<?= $this->Form->button('Sauvegarder') ?>


<?= $this->Form->end() ?> 