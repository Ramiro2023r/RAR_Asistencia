<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\UsuarioHorario $usuarioHorario
 * @var \Cake\Collection\CollectionInterface|string[] $usuarios
 * @var \Cake\Collection\CollectionInterface|string[] $horarios
 */
?>
<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card bg-glass border-0 shadow-lg">
                <div class="card-header bg-light-transparent text-white border-bottom-0 py-4 px-5">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-info-gradient text-white rounded-circle mr-3">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3 class="font-weight-bold mb-0"><?= $usuarioHorario->isNew() ? __('Asignar Horario') : __('Editar Asignación') ?></h3>
                    </div>
                </div>
                <div class="card-body p-5">
                    <?= $this->Form->create($usuarioHorario, ['class' => 'custom-form']) ?>
                    
                    <div class="form-row mb-4">
                        <div class="col-12">
                            <?= $this->Form->control('usuario_id', [
                                'options' => $usuarios,
                                'class' => 'form-control form-control-lg bg-input text-white border-0 custom-select-dark',
                                'label' => ['text' => 'Seleccionar Trabajador', 'class' => 'text-white-50 small font-weight-bold text-uppercase mb-2'],
                                'empty' => 'Elija un usuario...'
                            ]) ?>
                        </div>
                    </div>

                    <div class="form-row mb-4">
                        <div class="col-12">
                            <?= $this->Form->control('horario_id', [
                                'options' => $horarios,
                                'class' => 'form-control form-control-lg bg-input text-white border-0 custom-select-dark',
                                'label' => ['text' => 'Seleccionar Horario', 'class' => 'text-white-50 small font-weight-bold text-uppercase mb-2'],
                                'empty' => 'Elija un horario...'
                            ]) ?>
                        </div>
                    </div>

                    <div class="form-row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <?php 
                            $dias = [
                                1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 
                                4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'
                            ];
                            echo $this->Form->control('dia_semana', [
                                'options' => $dias,
                                'class' => 'form-control form-control-lg bg-input text-white border-0 custom-select-dark',
                                'label' => ['text' => 'Día de la Semana', 'class' => 'text-white-50 small font-weight-bold text-uppercase mb-2']
                            ]); 
                            ?>
                        </div>
                        <div class="col-md-6 d-flex align-items-end pb-2">
                             <div class="custom-control custom-switch custom-control-lg">
                                <?= $this->Form->checkbox('activo', ['class' => 'custom-control-input', 'id' => 'activoSwitch']) ?>
                                <label class="custom-control-label text-white-50 font-weight-bold" for="activoSwitch"><?= __('¿Asignación Activa?') ?></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row mt-5">
                        <div class="col-12 text-right">
                            <?= $this->Html->link(__('Cancelar'), ['action' => 'index'], ['class' => 'btn btn-link text-white-50 mr-3']) ?>
                            <?= $this->Form->button(__('Confirmar Asignación'), ['class' => 'btn btn-info btn-lg px-5 shadow rounded-pill']) ?>
                        </div>
                    </div>
                    
                    <?= $this->Form->end() ?>
                </div>
            </div>
            
            <div class="text-center mt-4 text-white-50 px-4">
                <p><small><i class="fas fa-lightbulb mr-2 text-warning"></i><?= __('Tip: Puede asignar múltiples horarios a un mismo trabajador para diferentes días de la semana.') ?></small></p>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-glass {
        background: rgba(15, 23, 42, 0.82); /* Higher opacity for form focus */
        backdrop-filter: blur(30px);
        -webkit-backdrop-filter: blur(30px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
    }
    .bg-light-transparent {
        background: rgba(255, 255, 255, 0.03);
    }
    .bg-input {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
    }
    .bg-input:focus {
        background: rgba(255, 255, 255, 0.12) !important;
        box-shadow: 0 0 0 0.2rem rgba(14, 165, 233, 0.25) !important;
        border-color: #0ea5e9 !important;
    }
    .custom-select-dark option {
        background: #0f172a; /* Solid dark slate for option readability */
        color: white;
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
    .bg-info-gradient {
        background: linear-gradient(135deg, #0ea5e9 0%, #2dd4bf 100%);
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
        background-color: #14b8a6;
    }
    .custom-control-input:checked ~ .custom-control-label::after {
        transform: translateX(1rem);
        background-color: #fff;
    }
</style>
