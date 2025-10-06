    <!-- About Section -->
    <section id="login" class="container content-section text-center">
        <div class="row">
            <div class="col-lg-8 col-lg-offset-2">
                <h2>Login</h2>
                <div class="form-group">
                    <label for="">Usuario</label>
                    <input type="text" autofocus class="form-control" id="usuario" name="usuario" placeholder="Ingresa tu usuario" style="text-transform:uppercase;">
                </div>
                <div class="form-group">
                    <label for="">Contraseña</label>
                    <input type="password" class="form-control" id="contra" name="contra" placeholder="INGRESA TU CONTRASEÑA" >
                </div>
                <button title="Ingresar" class="btn btn-lg btn-primary btn-block" type="button" onclick="verificarUsuario()">Ingresar</button>
            </div>
            <div id="ponermensaje" class="col-sm-offset-3">
        </div>  
        </div>
    </section>
    <!-- Contest Section -->
    <script type="text/javascript">
        function verificarUsuario()
        {
            var usuario = $('#usuario').val();
            var password = $('#contra').val();
            var validado = true;
            var id = 0;
            debugger
            console.log(usuario);
            console.log(password);
            $("#mensaje").remove();
            if(!usuario)
            {
                validado = false;
                $('#s_usuario').remove();
                $('#usuario').focus();
                $('#usuario').parent().parent().addClass('has-error');
                $('#usuario').parent().parent().append('<div class="alert alert-warning" id="s_usuario">Agrega tu usuario</div>');
            }
            else
            {
                $('#s_usuario').remove();
                $('#usuario').parent().removeClass('has-error');
            }
            if(!password)
            {
                validado = false;
                $('#s_contra').remove();
                $('#contra').focus();
                $('#contra').parent().parent().addClass('has-error');
                $('#contra').parent().parent().append('<div class="alert alert-warning" id="s_contra">Agrega tu contraseña</div>');
            }
            else
            {
                 $('#s_contra').remove();
                $('#contra').parent().parent().removeClass('has-error');
            }
            if(validado)
            {
                debugger
                $.ajax({
                    url: '<?php echo base_url(); ?>login/verificar/',
                    type: 'POST',
                    dataType: 'JSON',
                    data: {
                        usuario : usuario,
                        password : password
                    },
                })
                .done(function(data) {
                    console.log("success-login");
                    console.log(data);
                    if(data.status == 'NO')
                    {
                        $('#ponermensaje').parent().append('<div id="mensaje" class="alert alert-danger alert-dismissable col-md-6 col-md-offset-3"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> usuario y/o contraseña incorrecta</div>');
                    }
                    else if(data.status == 'OK')
                        window.location.href = "<?php echo base_url(); ?>inicio/contestar";
                })
                .fail(function() {
                    console.log("error-login");
                    $('.panel-body').append('<div id="mensaje" class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button><i class="fa fa-info-circle"></i>  <strong>Problema</strong> contacta al programador</div>');
                })
                .always(function() {
                    console.log("complete-login");
                });
            }
        }
    </script>