<div class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <a href="/" class="h1"><b>RAR</b>Asistencia</a>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Registra tu empresa para comenzar</p>

            <?= $this->Form->create(null) ?>
            <h5 class="text-muted border-bottom mb-3">Datos de la Empresa</h5>
            <div class="input-group mb-3">
                <input type="text" name="empresa_nombre" class="form-control" placeholder="Nombre de la Empresa" required>
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-building"></span>
                    </div>
                </div>
            </div>
            <div class="input-group mb-3">
                <select name="cantidad_trabajadores" class="form-control" required>
                    <option value="">Cantidad de Trabajadores</option>
                    <option value="1-10">1 - 10</option>
                    <option value="11-50">11 - 50</option>
                    <option value="51-200">51 - 200</option>
                    <option value="201+">Más de 200</option>
                </select>
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-users"></span>
                    </div>
                </div>
            </div>

            <h5 class="text-muted border-bottom mb-3 mt-4">Datos del Administrador</h5>
            <div class="input-group mb-3">
                <input type="text" name="admin_nombre" class="form-control" placeholder="Nombre Completo" required>
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-user"></span>
                    </div>
                </div>
            </div>
            <div class="input-group mb-3">
                <input type="email" name="email" class="form-control" placeholder="Correo Electrónico" required>
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-envelope"></span>
                    </div>
                </div>
            </div>
            <div class="input-group mb-3">
                <input type="text" name="username" class="form-control" placeholder="Nombre de Usuario (Login)" required>
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-id-card"></span>
                    </div>
                </div>
            </div>
            <div class="input-group mb-3">
                <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-lock"></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-block">Registrar Empresa</button>
                </div>
            </div>
            <?= $this->Form->end() ?>

            <div class="mt-3 text-center">
                <a href="<?= $this->Url->build(['controller' => 'Usuarios', 'action' => 'login']) ?>" class="text-center">Ya tengo una cuenta</a>
            </div>
        </div>
    </div>
</div>

<style>
    .login-box {
        width: 450px;
        margin: 50px auto;
    }
    @media (max-width: 576px) {
        .login-box {
            width: 90%;
        }
    }
</style>
