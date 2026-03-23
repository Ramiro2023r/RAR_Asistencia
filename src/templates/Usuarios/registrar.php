<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Gerware/Brandeable">
    <title>Registro de Usuario | Gerware - Sistema de Cotizaciones</title>
    <!-- Bootstrap Core CSS -->
    <?php
    echo $this->Html->meta(
        'favicon.png',
        '/favicon.png',
        ['type' => 'icon']
    );
    echo $this->Html->css("/assets/bootstrap/css/bootstrap.css");
    echo $this->Html->css("/assets/font-awesome/css/all.min.css");
    echo $this->Html->ScriptBlock("var base = '" . $this->Url->Build("/", ['fullBase' => true]) . "'");
    $ruta_fondo = '/'. $global_brand_data['global_fondo'];
    if (!file_exists($global_brand_data['global_fondo'])) {
        $ruta_fondo =  '/media/default_fondo.png';
    }

    ?>
    <style type="text/css">
        body {
            background-image: url('<?= $this->Url->image($ruta_fondo); ?>');
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: cover;
        }

        .container { margin-top: 5vh;}

        .card {
            border-radius: 1rem;
            color: <?= isset($global_brand_data['login_color_txt']) ? $global_brand_data['login_color_txt'] : "#000000" ?>;
        }

        .ingresar {
            color: <?= isset($global_brand_data['login_color_txt']) ? $global_brand_data['login_color_txt'] : "#2c75ff" ?>;
            border-color: <?= isset($global_brand_data['login_color_txt']) ? $global_brand_data['login_color_txt'] : "#2c75ff" ?>;
        }

        a {
            color: <?= isset($global_brand_data['login_color_txt']) && $global_brand_data['login_color_txt'] != "" ? $global_brand_data['login_color_txt'] : "#2c75ff" ?>;
        }

        div.creditos, div.recuperar-clave{
            text-align: center;
            font-size: 0.75rem;
        }
        .div-pwd-input{
            border: 1px solid #ced4da;
            border-radius: 5px;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        }
        .pwd-input{
            border: 0;
            outline: none;
            height: 38px;
            color: #495057;
            padding: 6px 12px;
            border-radius: 5px;
        }
        .div-pwd-input:focus-within {
            border-color: #80bdff;
            outline: 0;
            -webkit-box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
    </style>
    <script type="text/javascript">
        //<![CDATA[
        function showPwd () {
            var show = document.getElementById("div_show_pwd");
            var status = show.getAttribute('data-status');
            show.setAttribute('data-status' , status == 'true' ? 'false' : 'true' )
            if(status == 'true'){
                document.getElementById("claveRegister").setAttribute('type', 'password');
                show.innerHTML = '<i class="fas fa-eye"></i>'
            }else{
                document.getElementById("claveRegister").setAttribute('type', 'text');
                show.innerHTML = '<i class="fas fa-eye-slash"></i>'
            }
        }
        //]]>
    </script>
</head>
<body>
    <div class="container" >
        <div class="row">
            <div class="col-md-12 text-center ">
                <?php echo $this->Flash->render(); ?>
            </div>
            <div class=" col-lg-5 col-md-8 mx-auto" >
                <div class="card shadow" style="background-color: <?= isset($global_brand_data['login_fondo']) ? $global_brand_data['login_fondo'] : "#FFFFFF" ?>;">
                    <div class="card-body" >

                        <?= $this->Form->create($usuario);?>
                        <?php
                        $logo_ruta = "/" . isset($global_brand_data['global_logo']) ? $global_brand_data['global_logo'] : "";
                        $logo_por_defecto = true;
                        if (!(file_exists($global_brand_data['global_logo']))) {
                            $logo_ruta = "/media/default_logo.png";
                            $logo_por_defecto = false;
                        }
                        echo $this->Html->Image($logo_ruta, ['class'=> 'img img-fluid mb-3','pathPrefix' => '']);
                        ?>
                        <h4 class="text-center mb-4">Registro de Nueva Empresa</h4>
                        <fieldset>
                            <div class="alert alert-info">
                                <small><i class="fas fa-building"></i> Datos de la Empresa</small>
                            </div>
                            <div class="form-group">
                                <label>Nombre de la Empresa / Razón Social</label>
                                <input class="form-control" placeholder="Ej: Mi Empresa S.A.C." name="empresa_nombre" type="text" required autofocus autocomplete="off">
                            </div>
                            <hr>
                            <div class="alert alert-info">
                                <small><i class="fas fa-user-shield"></i> Datos del Administrador</small>
                            </div>
                            <div class="form-group">
                                <label>Nombre del Administrador</label>
                                <input class="form-control" placeholder="Nombre completo" name="nombre" type="text" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label>Usuario (para login)</label>
                                <input class="form-control" placeholder="Nombre de usuario" name="usuario" type="text" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label>Correo Electrónico</label>
                                <input class="form-control" placeholder="Correo electrónico" name="correo" type="email" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label>DNI</label>
                                <input class="form-control" placeholder="DNI" name="dni" type="text" required autocomplete="off">
                            </div>
                             <div class="form-group">
                                <label>Celular</label>
                                <input class="form-control" placeholder="Celular" name="celular" type="text" autocomplete="off">
                            </div>
                            <div class="form-group ">
                                <label>Contraseña</label>
                                <div class="d-flex align-items-center div-pwd-input">
                                    <input class="col pwd-input" placeholder="Clave" name="clave" id="claveRegister" type="password" required>
                                    <div class="px-2" style="cursor:pointer" id="div_show_pwd" data-status="false" onclick="showPwd()">
                                    <i class="fas fa-eye"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-outline-primary w-100 ingresar" id="btnRegister">
                                <i class="fa fa-user-plus fa-fw" ></i> Registrarse
                            </button>
                            <br/>
                            <br/>
                            <div class="text-center recuperar-clave">
                                <a href="<?= $this->Url->build(['action' => 'iniciarSesion']) ?>">
                                    ¿Ya tienes cuenta? Iniciar Sesión
                                </a>
                            </div>
                        </fieldset>
                        <?= $this->Form->end() ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
        echo $this->Html->Script("/assets/jquery/jquery.js");          // jQuery
        echo $this->Html->Script("/assets/bootstrap/js/bootstrap.bundle.min.js");          // bootstrap
    ?>
</body>
</html>
