<h1>Les elements</h1>

<ul>

 <?php foreach ($list as $line){?>
    <li>
        <?= $this->html->link($line->name,['controller' => 'Elements', 'action' => 'profil', $line->id]) ?>
    </li>

    <?php } ?>

</ul>
