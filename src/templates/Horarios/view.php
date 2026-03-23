<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Horario $horario
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Horario'), ['action' => 'edit', $horario->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Horario'), ['action' => 'delete', $horario->id], ['confirm' => __('Are you sure you want to delete # {0}?', $horario->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Horarios'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Horario'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="horarios view content">
            <h3><?= h($horario->nombre) ?></h3>
            <table>
                <tr>
                    <th><?= __('Empresa') ?></th>
                    <td><?= $horario->hasValue('empresa') ? $this->Html->link($horario->empresa->nombre, ['controller' => 'Empresas', 'action' => 'view', $horario->empresa->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($horario->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($horario->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tolerancia Minutos') ?></th>
                    <td><?= $this->Number->format($horario->tolerancia_minutos) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hora Entrada') ?></th>
                    <td><?= h($horario->hora_entrada) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hora Salida') ?></th>
                    <td><?= h($horario->hora_salida) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($horario->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($horario->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Activo') ?></th>
                    <td><?= $horario->activo ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Usuario Horarios') ?></h4>
                <?php if (!empty($horario->usuario_horarios)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Usuario Id') ?></th>
                            <th><?= __('Horario Id') ?></th>
                            <th><?= __('Dia Semana') ?></th>
                            <th><?= __('Activo') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($horario->usuario_horarios as $usuarioHorario) : ?>
                        <tr>
                            <td><?= h($usuarioHorario->id) ?></td>
                            <td><?= h($usuarioHorario->usuario_id) ?></td>
                            <td><?= h($usuarioHorario->horario_id) ?></td>
                            <td><?= h($usuarioHorario->dia_semana) ?></td>
                            <td><?= h($usuarioHorario->activo) ?></td>
                            <td><?= h($usuarioHorario->created) ?></td>
                            <td><?= h($usuarioHorario->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'UsuarioHorarios', 'action' => 'view', $usuarioHorario->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'UsuarioHorarios', 'action' => 'edit', $usuarioHorario->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'UsuarioHorarios', 'action' => 'delete', $usuarioHorario->id], ['confirm' => __('Are you sure you want to delete # {0}?', $usuarioHorario->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>