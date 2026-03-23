<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">Historial de Asistencias</h3>
            </div>
            
            <!-- Filter Form -->
            <div class="card-body border-bottom bg-light py-3">
                <form id="filter-form" method="GET" action="<?= $this->Url->build(['action' => 'index']) ?>" class="row align-items-end">
                    <div class="col-md-3">
                        <label class="small text-muted mb-1">Desde</label>
                        <input type="date" name="fecha_desde" class="form-control form-control-sm" value="<?= h($fecha_desde) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="small text-muted mb-1">Hasta</label>
                        <input type="date" name="fecha_hasta" class="form-control form-control-sm" value="<?= h($fecha_hasta) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="small text-muted mb-1">Trabajador</label>
                        <?php
                        $trabajadores_autocomplete = [];
                        $nombre_seleccionado = "";
                        if (isset($trabajadores)) {
                            foreach ($trabajadores as $id => $nombre) {
                                $trabajadores_autocomplete[] = ["value" => $nombre, "data" => $id];
                                if ($trabajador_id == $id) {
                                    $nombre_seleccionado = $nombre;
                                }
                            }
                        }
                        ?>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="txt-trabajador" class="form-control" placeholder="Escriba nombre del trabajador..." value="<?= h($nombre_seleccionado) ?>">
                            <input type="hidden" name="trabajador_id" id="trabajador-id" value="<?= h($trabajador_id) ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-sm btn-block mb-2">
                            <i class="fas fa-search mr-1"></i> Buscar
                        </button>
                        <button type="submit" formaction="<?= $this->Url->build(['action' => 'exportarExcel']) ?>" class="btn btn-success btn-sm btn-block">
                            <i class="fas fa-file-excel mr-1"></i> Exportar
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Trabajador</th>
                                <th>DNI</th>
                                <th>Tipo</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Ubicación</th>
                                <th>Método</th>
                                <th class="text-center">Foto</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($asistencias as $asistencia): ?>
                            <tr>
                                <td>
                                    <b><?= h($asistencia->usuario->nombre) ?></b>
                                </td>
                                <td><?= h($asistencia->dni_verificado) ?></td>
                                <td>
                                    <span class="badge badge-<?= $asistencia->tipo == 'ENTRADA' ? 'success' : 'warning' ?>">
                                        <?= h($asistencia->tipo) ?>
                                    </span>
                                </td>
                                <td><?= h($asistencia->fecha->format('d/m/Y')) ?></td>
                                <td><?= h($asistencia->hora->format('H:i:s')) ?></td>
                                <td class="small text-muted">
                                    <i class="fas fa-map-marker-alt"></i> 
                                    <?= h($asistencia->latitud) ?>, <?= h($asistencia->longitud) ?>
                                </td>
                                <td>
                                    <?php if (($asistencia->metodo ?? 'FOTO') == 'HUELLA'): ?>
                                        <span class="badge badge-info"><i class="fas fa-fingerprint"></i> HUELLA</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary"><i class="fas fa-camera"></i> FOTO</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($asistencia->foto_url): ?>
                                    <img src="<?= $this->Url->build('/' . $asistencia->foto_url) ?>" 
                                         class="img-thumbnail" style="height: 40px; cursor: pointer;"
                                         onclick="showPhoto('<?= $this->Url->build('/' . $asistencia->foto_url) ?>')">
                                    <?php else: ?>
                                    <span class="text-muted small">Sin foto</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?= $this->Form->postLink(
                                        '<i class="fas fa-trash"></i>',
                                        ['action' => 'delete', $asistencia->id],
                                        [
                                            'confirm' => '¿Está seguro de eliminar esta asistencia?',
                                            'escape' => false,
                                            'class' => 'btn btn-danger btn-sm',
                                            'title' => 'Eliminar'
                                        ]
                                    ) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if ($asistencias->count() == 0): ?>
                            <tr>
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    No se encontraron registros de asistencia.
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

<!-- Modal for Photo Preview -->
<div class="modal fade" id="photoModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 bg-transparent">
            <div class="modal-body p-0 text-center">
                <img id="modalPhoto" src="" class="img-fluid rounded shadow-lg">
                <button type="button" class="btn btn-light mt-3" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showPhoto(url) {
        document.getElementById('modalPhoto').src = url;
        $('#photoModal').modal('show');
    }

    window.addEventListener('load', function() {
        if (typeof $ === 'undefined') {
            console.error("jQuery not loaded!");
            return;
        }

        var trabajadoresData = <?= json_encode($trabajadores_autocomplete ?? []) ?>;
        
        // Debug
        console.log("Autocomplete data loaded:", trabajadoresData.length, "entries");

        if ($.fn.autocomplete) {
            $('#txt-trabajador').autocomplete({
                lookup: trabajadoresData,
                minChars: 1,
                onSelect: function (suggestion) {
                    $('#trabajador-id').val(suggestion.data);
                },
                onInvalidateSelection: function() {
                    $('#trabajador-id').val('');
                },
                showNoSuggestionNotice: true,
                noSuggestionNotice: 'No se encontraron resultados'
            });
        } else {
            console.warn("jQuery Autocomplete plugin not found!");
            // Fallback?
        }

        // Clear hidden ID if text is empty
        $('#txt-trabajador').on('keyup', function() {
            if ($(this).val() === '') {
                $('#trabajador-id').val('');
            }
        });
    });
</script>
<style>
    .autocomplete-suggestions { border: 1px solid #ced4da; background: #FFF; overflow: auto; border-radius: 4px; box-shadow: 0px 5px 10px rgba(0,0,0,0.2); z-index: 9999; }
    .autocomplete-suggestion { padding: 8px 12px; white-space: nowrap; overflow: hidden; cursor: pointer; }
    .autocomplete-selected { background: #007bff; color: #fff; }
    .autocomplete-suggestions strong { font-weight: bold; color: #007bff; }
    .autocomplete-selected strong { color: #fff; }
    .autocomplete-group { padding: 2px 5px; }
    .autocomplete-group strong { display: block; border-bottom: 1px solid #000; }
</style>
