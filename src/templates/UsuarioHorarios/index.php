<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\UsuarioHorario> $usuarioHorarios
 */
?>
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h2 class="text-white font-weight-bold mb-0">
                <i class="fas fa-user-clock mr-2"></i><?= __('Asignación de Horarios') ?>
            </h2>
            <?= $this->Html->link('<i class="fas fa-plus mr-1"></i> ' . __('Asignar Horario'), ['action' => 'add'], ['class' => 'btn btn-info btn-lg shadow-sm rounded-pill px-4', 'escape' => false]) ?>
        </div>
    </div>

    <div class="card bg-glass border-0 shadow-lg mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 custom-table">
                    <thead class="bg-light-transparent text-white">
                        <tr>
                            <th class="px-4 py-3"><?= $this->Paginator->sort('usuario_id', 'Trabajador') ?></th>
                            <th class="py-3 text-center"><?= $this->Paginator->sort('horario_id', 'Horario Asignado') ?></th>
                            <th class="py-3 text-center"><?= $this->Paginator->sort('dia_semana', 'Día de la Semana') ?></th>
                            <th class="py-3 text-center"><?= $this->Paginator->sort('activo', 'Estado') ?></th>
                            <th class="px-4 py-3 text-right"><? __('Acciones') ?></th>
                        </tr>
                    </thead>
                    <tbody class="text-white-50">
                        <?php 
                        $dias = [
                            1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 
                            4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'
                        ];
                        foreach ($usuarioHorarios as $usuarioHorario): ?>
                        <tr>
                            <td class="px-4 py-3 align-middle">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-info-gradient text-white mr-3">
                                        <?= strtoupper(substr($usuarioHorario->usuario->nombre, 0, 1)) ?>
                                    </div>
                                    <div>
                                        <span class="font-weight-bold text-white"><?= h($usuarioHorario->usuario->nombre) ?></span>
                                        <br>
                                        <small class="text-muted"><?= h($usuarioHorario->usuario->dni) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 align-middle text-center font-weight-bold text-white">
                                <span class="badge badge-soft-primary p-2 px-3">
                                    <i class="fas fa-clock mr-1"></i> <?= h($usuarioHorario->horario->nombre) ?>
                                </span>
                            </td>
                            <td class="py-3 align-middle text-center font-weight-bold text-white">
                                <span class="text-uppercase small"><?= $dias[$usuarioHorario->dia_semana] ?? 'N/A' ?></span>
                            </td>
                            <td class="py-3 align-middle text-center">
                                <?php if ($usuarioHorario->activo): ?>
                                    <span class="badge badge-pill badge-success border-0 px-3 py-2 shadow-sm">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-pill badge-danger border-0 px-3 py-2 shadow-sm">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 align-middle text-right actions">
                                <?= $this->Html->link('<i class="fas fa-edit"></i>', ['action' => 'edit', $usuarioHorario->id], ['class' => 'btn btn-sm btn-outline-warning rounded-circle mx-1', 'title' => 'Editar', 'escape' => false]) ?>
                                <?= $this->Form->postLink('<i class="fas fa-trash-alt"></i>', ['action' => 'delete', $usuarioHorario->id], ['confirm' => __('¿Eliminar esta asignación?'), 'class' => 'btn btn-sm btn-outline-danger rounded-circle mx-1', 'title' => 'Eliminar', 'escape' => false]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Paginación -->
    <div class="d-flex justify-content-between align-items-center text-white-50 px-2 mt-2">
        <div>
            <small><?= $this->Paginator->counter(__('Mostrando {{current}} registro(s) de {{count}} totales')) ?></small>
        </div>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <?= $this->Paginator->prev('<i class="fas fa-chevron-left"></i>', ['class' => 'page-item', 'escape' => false]) ?>
                <?= $this->Paginator->numbers(['class' => 'page-item']) ?>
                <?= $this->Paginator->next('<i class="fas fa-chevron-right"></i>', ['class' => 'page-item', 'escape' => false]) ?>
            </ul>
        </nav>
    </div>
</div>

<style>
    .bg-glass {
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }
    .bg-light-transparent {
        background: rgba(255, 255, 255, 0.03);
    }
    .text-white-50 {
        color: rgba(255, 255, 255, 0.65) !important;
    }
    .custom-table thead th {
        border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05rem;
        font-weight: 700;
        color: #94a3b8;
    }
    .custom-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    .custom-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.04) !important;
    }
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    .bg-info-gradient {
        background: linear-gradient(135deg, #0ea5e9 0%, #2dd4bf 100%);
    }
    .badge-soft-primary {
        background-color: rgba(99, 102, 241, 0.15);
        color: #818cf8 !important;
    }
    .pagination .page-link {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.1);
        color: white;
    }
</style>