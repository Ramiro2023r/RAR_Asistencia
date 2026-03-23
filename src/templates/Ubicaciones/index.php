<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h3 class="card-title">Zonas de Asistencia Permitidas (Geofencing)</h3>
                <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary btn-sm ml-auto">
                    <i class="fas fa-plus"></i> Nueva Zona
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Latitud</th>
                                <th>Longitud</th>
                                <th>Radio (mts)</th>
                                <th>Estado</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ubicaciones as $ubi): ?>
                            <tr>
                                <td><b><?= h($ubi->nombre) ?></b></td>
                                <td class="text-muted"><?= h($ubi->latitud) ?></td>
                                <td class="text-muted"><?= h($ubi->longitud) ?></td>
                                <td>
                                    <span class="badge badge-info"><?= h($ubi->radio_metros) ?> m</span>
                                </td>
                                <td>
                                    <?php if ($ubi->activo): ?>
                                    <span class="badge badge-success">Activo</span>
                                    <?php else: ?>
                                    <span class="badge badge-danger">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right">
                                    <a href="<?= $this->Url->build(['action' => 'edit', $ubi->id]) ?>" class="btn btn-xs btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?= $this->Form->postLink(
                                        '<i class="fas fa-trash"></i>',
                                        ['action' => 'delete', $ubi->id],
                                        ['confirm' => __('¿Seguro que desea eliminar esta zona?'), 'class' => 'btn btn-xs btn-danger', 'escape' => false]
                                    ) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if ($ubicaciones->count() == 0): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No hay zonas configuradas. <a href="<?= $this->Url->build(['action' => 'add']) ?>">Agrega la primera aquí</a>.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <?= $this->element('paginador') ?>
            </div>
        </div>
    </div>
</div>
