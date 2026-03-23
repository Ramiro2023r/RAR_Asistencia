<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UsuarioHorario $usuarioHorario
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Usuario Horario'), ['action' => 'edit', $usuarioHorario->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Usuario Horario'), ['action' => 'delete', $usuarioHorario->id], ['confirm' => __('Are you sure you want to delete # {0}?', $usuarioHorario->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Usuario Horarios'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Usuario Horario'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="usuarioHorarios view content">
            <h3><?= h($usuarioHorario->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Usuario') ?></th>
                    <td><?= $usuarioHorario->hasValue('usuario') ? $this->Html->link($usuarioHorario->usuario->nombre, ['controller' => 'Usuarios', 'action' => 'view', $usuarioHorario->usuario->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Horario') ?></th>
                    <td><?= $usuarioHorario->hasValue('horario') ? $this->Html->link($usuarioHorario->horario->nombre, ['controller' => 'Horarios', 'action' => 'view', $usuarioHorario->horario->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($usuarioHorario->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Dia Semana') ?></th>
                    <td><?= $this->Number->format($usuarioHorario->dia_semana) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($usuarioHorario->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($usuarioHorario->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Activo') ?></th>
                    <td><?= $usuarioHorario->activo ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>