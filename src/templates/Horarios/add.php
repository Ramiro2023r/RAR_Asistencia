<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Horario $horario
 * @var \Cake\Collection\CollectionInterface|string[] $empresas
 */
?>
<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card bg-glass border-0 shadow-lg">
                <div class="card-header bg-light-transparent text-white border-bottom-0 py-4 px-5">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-primary-gradient text-white rounded-circle mr-3">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <h3 class="font-weight-bold mb-0"><?= $horario->isNew() ? __('Nuevo Horario') : __('Editar Horario') ?></h3>
                    </div>
                </div>
                <div class="card-body p-5">
                    <?= $this->Form->create($horario, ['class' => 'custom-form']) ?>
                    
                    <div class="form-row mb-4">
                        <div class="col-12">
                            <?= $this->Form->control('nombre', [
                                'class' => 'form-control form-control-lg bg-input text-white border-0',
                                'placeholder' => 'Ej. Turno Mañana',
                                'label' => ['text' => 'Nombre del Horario', 'class' => 'text-white-50 small font-weight-bold text-uppercase mb-2']
                            ]) ?>
                        </div>
                    </div>

                    <div class="form-row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <?= $this->Form->control('hora_entrada', [
                                'class' => 'form-control form-control-lg bg-input text-white border-0',
                                'label' => ['text' => 'Hora de Entrada', 'class' => 'text-white-50 small font-weight-bold text-uppercase mb-2']
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $this->Form->control('hora_salida', [
                                'class' => 'form-control form-control-lg bg-input text-white border-0',
                                'label' => ['text' => 'Hora de Salida', 'class' => 'text-white-50 small font-weight-bold text-uppercase mb-2']
                            ]) ?>
                        </div>
                    </div>

                    <div class="form-row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <?= $this->Form->control('tolerancia_minutos', [
                                'class' => 'form-control form-control-lg bg-input text-white border-0',
                                'placeholder' => '0',
                                'min' => 0,
                                'label' => ['text' => 'Tolerancia (Minutos)', 'class' => 'text-white-50 small font-weight-bold text-uppercase mb-2']
                            ]) ?>
                        </div>
                        <div class="col-md-6 d-flex align-items-end pb-2">
                             <div class="custom-control custom-switch custom-control-lg">
                                <?= $this->Form->checkbox('activo', ['class' => 'custom-control-input', 'id' => 'activoSwitch']) ?>
                                <label class="custom-control-label text-white-50 font-weight-bold" for="activoSwitch"><?= __('¿Horario Activo?') ?></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row mt-5">
                        <div class="col-12 text-right">
                            <?= $this->Html->link(__('Cancelar'), ['action' => 'index'], ['class' => 'btn btn-link text-white-50 mr-3']) ?>
                            <?= $this->Form->button(__('Guardar Cambios'), ['class' => 'btn btn-success btn-lg px-5 shadow rounded-pill']) ?>
                        </div>
                    </div>
                    
                    <?= $this->Form->end() ?>
                </div>
            </div>
            
            <div class="text-center mt-4 text-white-50">
                <p><i class="fas fa-info-circle mr-2"></i><?= __('Este horario podrá ser asignado a cualquier trabajador posteriormente.') ?></p>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-glass {
        background: rgba(15, 23, 42, 0.8); /* Darker Slate for forms */
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
    }
    .bg-light-transparent {
        background: rgba(255, 255, 255, 0.03);
    }
    .bg-input {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }
    .bg-input:focus {
        background: rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25) !important;
        border-color: #6366f1 !important;
    }
    .text-white-50 {
        color: rgba(255, 255, 255, 0.65) !important;
    }
    .icon-shape {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .bg-primary-gradient {
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    }
    
    /* Custom switch styling */
    .custom-control-lg .custom-control-label::before {
        height: 1.5rem;
        width: 2.5rem;
        border-radius: 1rem;
        background-color: rgba(255, 255, 255, 0.1);
        border: none;
    }
    .custom-control-lg .custom-control-label::after {
        top: calc(0.25rem + -1px);
        left: calc(-2.5rem + 0.25rem);
        width: calc(1rem);
        height: calc(1rem);
        background-color: #94a3b8;
        border-radius: 1rem;
    }
    .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #10b981;
    }
    .custom-control-input:checked ~ .custom-control-label::after {
        transform: translateX(1rem);
        background-color: #fff;
    }
</style>
