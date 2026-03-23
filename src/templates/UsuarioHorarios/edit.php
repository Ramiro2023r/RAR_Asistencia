<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UsuarioHorario $usuarioHorario
 * @var string[]|\Cake\Collection\CollectionInterface $usuarios
 * @var string[]|\Cake\Collection\CollectionInterface $horarios
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $usuarioHorario->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $usuarioHorario->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Usuario Horarios'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usuarioHorarios form content">
            <?= $this->Form->create($usuarioHorario) ?>
            <fieldset>
                <legend><?= __('Edit Usuario Horario') ?></legend>
                <?php
                    echo $this->Form->control('usuario_id', ['options' => $usuarios]);
                    echo $this->Form->control('horario_id', ['options' => $horarios]);
                    echo $this->Form->control('dia_semana');
                    echo $this->Form->control('activo');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
