<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Horario> $horarios
 */
?>
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h2 class="text-white font-weight-bold mb-0">
                <i class="fas fa-calendar-alt mr-2"></i><?= __('Gestión de Horarios') ?>
            </h2>
            <?= $this->Html->link('<i class="fas fa-plus mr-1"></i> ' . __('Nuevo Horario'), ['action' => 'add'], ['class' => 'btn btn-success btn-lg shadow-sm rounded-pill px-4', 'escape' => false]) ?>
        </div>
    </div>

    <div class="card bg-glass border-0 shadow-lg mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 custom-table">
                    <thead class="bg-light-transparent text-white">
                        <tr>
                            <th class="px-4 py-3"><?= $this->Paginator->sort('nombre', 'Nombre del Horario') ?></th>
                            <th class="py-3 text-center"><?= $this->Paginator->sort('hora_entrada', 'Entrada') ?></th>
                            <th class="py-3 text-center"><?= $this->Paginator->sort('hora_salida', 'Salida') ?></th>
                            <th class="py-3 text-center"><?= $this->Paginator->sort('tolerancia_minutos', 'Tolerancia') ?></th>
                            <th class="py-3 text-center"><?= $this->Paginator->sort('activo', 'Estado') ?></th>
                            <th class="px-4 py-3 text-right"><?= __('Acciones') ?></th>
                        </tr>
                    </thead>
                    <tbody class="text-white-50">
                        <?php foreach ($horarios as $horario): ?>
                        <tr>
                            <td class="px-4 py-3 align-middle">
                                <div class="d-flex align-items-center">
                                    <div class="icon-shape bg-primary-gradient text-white rounded-circle mr-3">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <span class="font-weight-bold text-white"><?= h($horario->nombre) ?></span>
                                        <br>
                                        <small class="text-muted"><?= $horario->hasValue('empresa') ? h($horario->empresa->nombre) : '' ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 align-middle text-center font-weight-bold text-white">
                                <span class="badge badge-soft-info p-2 px-3"><?= h($horario->hora_entrada->format('H:i')) ?></span>
                            </td>
                            <td class="py-3 align-middle text-center font-weight-bold text-white">
                                <span class="badge badge-soft-warning p-2 px-3"><?= h($horario->hora_salida->format('H:i')) ?></span>
                            </td>
                            <td class="py-3 align-middle text-center">
                                <span class="text-info"><?= $this->Number->format($horario->tolerancia_minutos) ?> min</span>
                            </td>
                            <td class="py-3 align-middle text-center">
                                <?php if ($horario->activo): ?>
                                    <span class="badge badge-pill badge-success border-0 px-3 py-2 shadow-sm">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-pill badge-danger border-0 px-3 py-2 shadow-sm">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 align-middle text-right actions">
                                <?= $this->Html->link('<i class="fas fa-eye"></i>', ['action' => 'view', $horario->id], ['class' => 'btn btn-sm btn-outline-info rounded-circle mx-1', 'title' => 'Ver', 'escape' => false]) ?>
                                <?= $this->Html->link('<i class="fas fa-edit"></i>', ['action' => 'edit', $horario->id], ['class' => 'btn btn-sm btn-outline-warning rounded-circle mx-1', 'title' => 'Editar', 'escape' => false]) ?>
                                <?= $this->Form->postLink('<i class="fas fa-trash-alt"></i>', ['action' => 'delete', $horario->id], ['confirm' => __('¿Está seguro que desea eliminar el horario: {0}?', $horario->nombre), 'class' => 'btn btn-sm btn-outline-danger rounded-circle mx-1', 'title' => 'Eliminar', 'escape' => false]) ?>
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
        background: rgba(15, 23, 42, 0.75); /* Dark Slate / Navy background */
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
        color: #94a3b8; /* Light muted slate for headers */
    }
    .custom-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    .custom-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.04) !important;
    }
    .icon-shape {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .bg-primary-gradient {
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }
    .badge-soft-info {
        background-color: rgba(14, 165, 233, 0.2);
        color: #38bdf8 !important;
    }
    .badge-soft-warning {
        background-color: rgba(245, 158, 11, 0.2);
        color: #fbbf24 !important;
    }
    /* ... existing button styles ... */
</style>
    .btn-outline-info:hover, .btn-outline-warning:hover, .btn-outline-danger:hover {
        color: white !important;
    }
    .pagination .page-link {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.1);
        color: white;
    }
    .pagination .active .page-link {
        background: #6e8efb;
        border-color: #6e8efb;
    }
</style>