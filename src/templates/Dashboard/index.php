<div class="row">
    <!-- Stat Cards -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $total_workers ?></h3>
                <p>Total Trabajadores</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="<?= $this->Url->build(['controller' => 'Usuarios', 'action' => 'index']) ?>" class="small-box-footer">Ver todos <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $asistencias_today ?></h3>
                <p>Asistencias Hoy</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <a href="<?= $this->Url->build(['controller' => 'Asistencias', 'action' => 'index']) ?>" class="small-box-footer">Ver detalles <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <?php $ausencias = $total_workers - $asistencias_today; ?>
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $ausencias > 0 ? $ausencias : 0 ?></h3>
                <p>Ausencias Hoy</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-times"></i>
            </div>
            <a href="#" class="small-box-footer">&nbsp;</a>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-history mr-1"></i> Actividad Reciente</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php foreach ($recent_activity as $act): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= h($act->usuario->nombre) ?></strong> marcó 
                            <span class="badge badge-<?= $act->tipo == 'ENTRADA' ? 'success' : 'warning' ?>"><?= $act->tipo ?></span>
                        </div>
                        <span class="text-muted small"><?= $act->hora->format('H:i') ?></span>
                    </li>
                    <?php endforeach; ?>
                    <?php if (empty($recent_activity)): ?>
                    <li class="list-group-item text-center text-muted py-4">Sin actividad hoy.</li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="card-footer text-center">
                <a href="<?= $this->Url->build(['controller' => 'Asistencias', 'action' => 'index']) ?>">Ver todo el historial</a>
            </div>
        </div>
    </div>
</div>
