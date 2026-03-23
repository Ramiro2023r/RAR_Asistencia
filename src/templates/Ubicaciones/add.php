<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><?= isset($ubicacion->id) ? 'Editar' : 'Nueva' ?> Zona de Asistencia</h3>
            </div>
            <?= $this->Form->create($ubicacion) ?>
            <?= $this->element('form_ubicacion_map', ['ubicacion' => $ubicacion]) ?>
            <div class="card-footer text-right">
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-default mr-2">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar Configuración</button>
            </div>
            <?= $this->Form->end() ?>
        </div>
        
        <div class="alert alert-info py-2">
            <i class="fas fa-info-circle mr-2"></i> <b>Tip:</b> Puedes obtener tus coordenadas desde Google Maps haciendo clic derecho sobre el lugar y copiando los números.
        </div>
    </div>
</div>
