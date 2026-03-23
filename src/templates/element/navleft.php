<ul class="list-unstyled gw-navleft">
    <li>
        <a href="<?= $this->Url->Build(['controller' => 'Dashboard', 'action' => 'index']) ?>">
            <i class="fas fa-chart-line fa-fw"></i> Inicio
        </a>
    </li>
    
    <li>
        <a href="<?= $this->Url->Build(['controller' => 'Asistencias', 'action' => 'marcar']) ?>">
            <i class="fas fa-clock fa-fw"></i> Marcar Asistencia
        </a>
    </li>

    <li>
        <a href="<?= $this->Url->Build(['controller' => 'Biometrias', 'action' => 'registrar']) ?>">
            <i class="fas fa-fingerprint fa-fw"></i> Vincular Huella
        </a>
    </li>

    <?php if ($usuario_sesion['rol'] == 'ADMIN' || $usuario_sesion['rol'] == 'ADM'): ?>
    <li>
        <a href="<?= $this->Url->Build(['controller' => 'Asistencias', 'action' => 'index']) ?>">
            <i class="fas fa-history fa-fw"></i> Historial / Reportes
        </a>
    </li>

    <li>
        <a href="<?= $this->Url->Build(['controller' => 'Ubicaciones', 'action' => 'index']) ?>">
            <i class="fas fa-map-marker-alt fa-fw"></i> Zonas Permitidas
        </a>
    </li>

    <li>
        <a href="<?= $this->Url->Build(['controller' => 'Usuarios', 'action' => 'index']) ?>">
            <i class="fas fa-users fa-fw"></i> Usuarios / Trabajadores
        </a>
    </li>

    <li>
        <a href="<?= $this->Url->Build(['controller' => 'Horarios', 'action' => 'index']) ?>">
            <i class="fas fa-calendar-alt fa-fw"></i> Gestión de Horarios
        </a>
    </li>

    <li>
        <a href="<?= $this->Url->Build(['controller' => 'UsuarioHorarios', 'action' => 'index']) ?>">
            <i class="fas fa-user-clock fa-fw"></i> Asignación de Horarios
        </a>
    </li>
    
    <li>
        <a href="<?= $this->Url->Build(['controller' => 'Empresas', 'action' => 'edit']) ?>">
            <i class="fas fa-building fa-fw"></i> Datos de la Empresa
        </a>
    </li>

    <?php endif; ?>

    <li>
        <hr />
        <?= $this->Html->Link("<i class='fas fa-sign-out-alt fa-fw'></i> Salir del Sistema", ['controller' => 'Usuarios', 'action' =>  'cerrarSesion'], ['class' => '', 'escape' => false]); ?>
    </li>

</ul>