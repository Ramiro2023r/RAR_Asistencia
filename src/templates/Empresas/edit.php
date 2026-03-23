<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-building"></i> Datos de la Empresa</h3>
            </div>
            <div class="card-body">
                <?= $this->Form->create($empresa) ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nombre de la Empresa</label>
                            <?= $this->Form->control('nombre', ['class' => 'form-control', 'label' => false]); ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>RUC</label>
                            <?= $this->Form->control('ruc', ['class' => 'form-control', 'label' => false, 'placeholder' => 'RUC de 11 dígitos']); ?>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Dirección</label>
                    <?= $this->Form->control('direccion', ['class' => 'form-control', 'label' => false, 'placeholder' => 'Dirección fiscal']); ?>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Teléfono / Celular</label>
                            <?= $this->Form->control('telefono', ['class' => 'form-control', 'label' => false]); ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Correo Electrónico (Contacto)</label>
                            <?= $this->Form->control('correo', ['class' => 'form-control', 'label' => false]); ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Representante Legal</label>
                            <?= $this->Form->control('representante', ['class' => 'form-control', 'label' => false]); ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Página Web</label>
                            <?= $this->Form->control('pagina_web', ['class' => 'form-control', 'label' => false, 'placeholder' => 'https://...']); ?>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="form-group">
                    <label>Cantidad de Trabajadores Registrados</label>
                    <input type="text" class="form-control" value="<?= $trabajadoresCount ?>" readonly disabled>
                    <small class="text-muted">Este valor se calcula automáticamente según los usuarios registrados con rol TRABAJADOR.</small>
                </div>
                
                <div class="text-right mt-3">
                    <?= $this->Form->button('<i class="fas fa-save"></i> Guardar Cambios', ['class' => 'btn btn-success']) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>
