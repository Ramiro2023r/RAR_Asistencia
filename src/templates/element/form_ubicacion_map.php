<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Ubicacion $ubicacion
 */

// Default to user's location or a central point if empty
$defaultLat = $ubicacion->latitud ?: '-12.046374'; 
$defaultLon = $ubicacion->longitud ?: '-77.042793';
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<div class="card-body">
    <div class="form-group">
        <label>Nombre de la Ubicación (ej: Oficina Central)</label>
        <?= $this->Form->control('nombre', ['label' => false, 'class' => 'form-control', 'required' => true]) ?>
    </div>

    <!-- Map Container -->
    <div class="form-group">
        <label>Seleccione la Ubicación en el Mapa</label>
        <div id="map" style="height: 400px; width: 100%; border-radius: 5px; border: 1px solid #ced4da;"></div>
        <small class="text-muted"><i class="fas fa-info-circle"></i> Arrastre el marcador o haga clic en el mapa para actualizar la ubicación.</small>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Latitud</label>
                <?= $this->Form->control('latitud', ['label' => false, 'class' => 'form-control', 'required' => true, 'id' => 'latitud_input', 'readonly' => false]) ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Longitud</label>
                <?= $this->Form->control('longitud', ['label' => false, 'class' => 'form-control', 'required' => true, 'id' => 'longitud_input', 'readonly' => false]) ?>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label>Radio Permitido (Metros)</label>
        <?= $this->Form->control('radio_metros', ['label' => false, 'class' => 'form-control', 'type' => 'number', 'default' => 100, 'required' => true, 'id' => 'radio_input']) ?>
        <small class="text-muted text-italic">Distancia máxima en metros donde el trabajador podrá marcar.</small>
    </div>

    <div class="form-group custom-control custom-switch">
        <input type="checkbox" name="activo" class="custom-control-input" id="activoSwitch" value="1" <?= $ubicacion->activo !== false ? 'checked' : '' ?>>
        <label class="custom-control-label" for="activoSwitch">Ubicación Activa</label>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var lat = <?= json_encode($defaultLat) ?>;
    var lng = <?= json_encode($defaultLon) ?>;
    var radius = <?= $ubicacion->radio_metros ?: 100 ?>;

    var map = L.map('map').setView([lat, lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    var marker = L.marker([lat, lng], {draggable: true}).addTo(map);
    var circle = L.circle([lat, lng], {
        color: 'blue',
        fillColor: '#30f',
        fillOpacity: 0.1,
        radius: radius
    }).addTo(map);

    function updatePosition(lat, lng) {
        document.getElementById('latitud_input').value = lat;
        document.getElementById('longitud_input').value = lng;
        marker.setLatLng([lat, lng]);
        circle.setLatLng([lat, lng]);
        map.panTo([lat, lng]);
    }

    function updateRadius(r) {
        circle.setRadius(r);
    }

    marker.on('dragend', function(e) {
        var position = marker.getLatLng();
        updatePosition(position.lat, position.lng);
    });

    map.on('click', function(e) {
        updatePosition(e.latlng.lat, e.latlng.lng);
    });

    // Update map when inputs change manually
    document.getElementById('latitud_input').addEventListener('change', function() {
        updatePosition(this.value, document.getElementById('longitud_input').value);
    });

    document.getElementById('longitud_input').addEventListener('change', function() {
        updatePosition(document.getElementById('latitud_input').value, this.value);
    });

    document.getElementById('radio_input').addEventListener('input', function() {
        updateRadius(this.value);
    });
    
    // Attempt to get user's current location if creating new
    <?php if(!$ubicacion->id): ?>
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            updatePosition(position.coords.latitude, position.coords.longitude);
        });
    }
    <?php endif; ?>
});
</script>
