<section id="contestar" class="content-section text-center">
    <!-- Page Content -->
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <p class="lead">Registrar emergencia!!</p>
                <!--<div class="bs-example bs-example-tabs" data-example-id="togglable-tabs">
                    <ul id="myTabs" class="nav nav-tabs" role="tablist">
                      <li role="presentation" id="informacion" class="active"><a href="#informacion_tab" id="informacion-tab" role="tab" data-toggle="tab" aria-controls="informacion" aria-expanded="false">Información previa</a></li>
                      <li role="presentation" id="problemas"><a href="#problemas_tab" role="tab" id="problemas-tab" data-toggle="tab" aria-controls="problemas" aria-expanded="true">Problemas en salud</a></li>
                      <li role="presentation" id="infra"><a href="#infra_tab" role="tab" id="infra-tab" data-toggle="tab" aria-controls="infra" aria-expanded="true">Infraestructura en salud</a></li>
                      <li role="presentation" id="personal"><a href="#personal_tab" role="tab" id="personal-tab" data-toggle="tab" aria-controls="personal" aria-expanded="true">Problemas en personal afectado</a></li>
                      <li role="presentation" id="lineas"><a href="#lineas_tab" role="tab" id="profile-tab" data-toggle="tab" aria-controls="profile" aria-expanded="true">Problemas en lineas vitales</a></li>
                      <li role="presentation" id="terminar"><a href="#terminar_tab" role="tab" id="profile-tab" data-toggle="tab" aria-controls="profile" aria-expanded="true">Para terminar</a></li>
                    </ul>
                    <div id="myTabContent" class="tab-content">
                        <div role="tabpanel" class="tab-pane fade active in" id="informacion_tab" aria-labelledby="informacion-tab">
                            <form method="POST" role="form">
                                <legend>Ingresa información previa para poder evaluar</legend>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Centro de salud</label>
                                            <input type="text" class="form-control" id="centro" name="centro" readonly value="<?php echo $this->session->userdata('usuario'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Municipio</label>
                                            <select name="municipio" class="form-control" id="municipio">
                                                <option value="Colima">Colima</option>
                                                <option value="Comala">Comala</option>
                                                <option value="Coquimatlan">Coquimatlan</option>
                                                <option value="Cuahútemoc">Cuahútemoc</option>
                                                <option value="Villa de Alvarez">Villa de Álvarez</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Estado</label>
                                            <input type="text" class="form-control" id="estado" name="estado" readonly value="Colima">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Jurisdicción</label>
                                            <select name="jurisdiccion"  class="form-control" id="jurisdiccion">
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Fecha</label>
                                            <input type="date" class="form-control" id="fecha" name="fecha" placeholder="Ingresa la fecha">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Morbilidad preexistente</label>
                                            <select name="morbilidad" class="form-control" id="morbilidad">
                                                <option value="">Seleccione</option>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Densisdad de población</label>
                                            <select name="densidad" class="form-control" id="densidad">
                                                <option value="">Seleccione</option>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Croquis del lugar afetado</label>
                                            <select name="croquis" class="form-control" id="croquis">
                                                <option value="">Seleccione</option>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Infraestrutura de salud y sanitaria</label>
                                            <select name="infraestructura" class="form-control" id="infraestructuratipo">
                                                <option value="">Seleccione</option>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <legend>Descripción del Fenomeno</legend>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Tipo</label>
                                            <textarea class="form-control" id="tipo" name="tipo" rows="4" cols="50" maxlength="200"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Caracteristica</label>
                                            <textarea class="form-control" id="caracteristica" name="caracteristica" rows="4" cols="50" maxlength="200"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" onclick="setPrevia()" class="btn btn-primary">Guardar</button>
                            </form>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="problemas_tab" aria-labelledby="problemas-tab">
                            <form action="" method="POST" role="form">
                                <legend>Mortalidad</legend>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">¿Existe?</label>
                                            <select name="existe_mort"  class="form-control" id="existe_mort">
                                                <option value="">SELECCIONA</option>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                    </div></div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="">¿Cuántos?</label>
                                            <div class="radio" id="cuan_mort">
                                                <label class="radio-inline"><input type="radio" id="cuan_1_mort" name="cuan_morta" value="de 1 a 4">de 1 a 4</label>
                                                <label class="radio-inline"><input type="radio" id="cuan_2_mort" name="cuan_morta" value="de 5 a 19">de 5 a 19</label>
                                                <label class="radio-inline"><input type="radio" id="cuan_3_mort" name="cuan_morta" value="20 y más">20 y más</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    Comentario
                                    <textarea class="form-control" id="comentario_mort" name="comentario_mort" rows="4" cols="50" maxlength="200"></textarea>
                                </div>
                                <legend>Morbilidad</legend>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">¿Existe?</label>
                                            <select name="existe_morb"  class="form-control" id="existe_morb">
                                                <option value="">SELECCIONA</option>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="">¿Cuántos?</label>
                                            <div class="radio" id="cuan_morb">
                                                <label class="radio-inline"><input type="radio" id="cuan_1_morb" name="cuan_morbi" value="de 1 a 4">de 1 a 4</label>
                                                <label class="radio-inline"><input type="radio" id="cuan_2_morb" name="cuan_morbi" value="de 5 a 19">de 5 a 19</label>
                                                <label class="radio-inline"><input type="radio" id="cuan_3_morb" name="cuan_morbi" value="20 y más">20 y más</label>
                                        </div></div>
                                    </div>
                                </div>
                                <div class="row">
                                    Comentario
                                    <textarea class="form-control" id="comentario_morb" name="comentario_morb" rows="4" cols="50" maxlength="200"></textarea>
                                </div>
                                <br>
                                <button type="button" onclick="setEmergencia()" class="btn btn-primary">Guardar</button>
                            </form>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="infra_tab" aria-labelledby="infra-tab">
                            <form action="" method="POST" role="form">
                                <legend>Condiciones de la infraestructura en salud</legend>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Tipo</label>
                                            <select name="existe_mort"  class="form-control" id="tipo_existe_mort">
                                                <option value="">SELECCIONA</option>
                                                <option value="C.S. Rural">C.S. RURAL</option>
                                                <option value="C.S. Urbano">C.S. URBANO</option>
                                                <option value="Hospital">HOSPITAL</option>
                                                <option value="Casa">CASA DE SALUD</option>
                                                <option value="Oficina">OFICINA</option>
                                                <option value="Unidad movil">UNIDAD MOVIL</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Problemas</label>
                                            <div class="radio" id="problemas_panel">
                                                <label class="radio-inline"><input type="radio" id="sin_da" name="problemas" value="1">Sin daños</label>
                                                <label class="radio-inline"><input type="radio" id="con_da" name="problemas" value="2">Con daños y funciona</label>
                                                <label class="radio-inline"><input type="radio" id="destru" name="problemas" value="3">Destruida</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" onclick="setInfraestructura()" class="btn btn-primary">Guardar</button>
                            </form>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="personal_tab" aria-labelledby="personal-tab">
                            <form method="POST" role="form">
                                <legend>Area médica</legend>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">¿Con daños?</label>
                                            <select name="existe_mort"  class="form-control" id="existe_danos_medica">
                                                <option value="">SELECCIONA</option>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">¿Cúantos lesionados?</label>
                                            <input type="number" class="form-control" id="cuantos_lesionados_medica" name="cuantos_lesionados_medica">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">¿Cúantas defunciones?</label>
                                            <input type="number" class="form-control" id="cuantos_defunciones_medica" name="cuantos_defunciones_medica">
                                        </div>
                                    </div>
                                </div>
                                <legend>Area enfermería</legend>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">¿Con daños?</label>
                                            <select name="existe_mort"  class="form-control" id="existe_danos_enfermeria">
                                                <option value="">SELECCIONA</option>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">¿Cúantos lesionados?</label>
                                            <input type="number" class="form-control" id="cuantos_lesionados_enfermeria" name="cuantos_lesionados_enfermeria">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">¿Cúantas defunciones?</label>
                                            <input type="number" class="form-control" id="cuantos_defunciones_enfermeria" name="cuantos_defunciones_enfermeria">
                                        </div>
                                    </div>
                                </div>
                                <legend>Otro personal</legend>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">¿Con daños?</label>
                                            <select name="existe_mort" class="form-control" id="existe_danos_personal">
                                                <option value="">SELECCIONA</option>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">¿Cúantos lesionados?</label>
                                            <input type="number" class="form-control" id="cuantos_lesionados_personal" name="cuantos_lesionados_personal">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">¿Cúantas defunciones?</label>
                                            <input type="number" class="form-control" id="cuantos_defunciones_personal" name="cuantos_defunciones_personal">
                                        </div>
                                    </div>
                                </div>
                                <button type="button" onclick="setDanos()" class="btn btn-primary">Guardar</button>
                            </form>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="lineas_tab" aria-labelledby="lineas-tab">
                            <form method="POST" role="form">
                                <div class="form-group">
                                    <div class="row">
                                        <legend>Problemas en lineas Vítales</legend>
                                        <div class="col-md-3">
                                            <label for="">Red de agua potable</label>
                                            <select name="red_agua"  class="form-control" id="red_agua">
                                                <option value="">SELECCIONA</option>
                                                <option value="FUNCIONA">FUNCIONA</option>
                                                <option value="CON RIESGO">CON RIESGO</option>
                                                <option value="NO FUNCIONA">NO FUNCIONA</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Red de alcantarillado</label>
                                            <select name="red_alcantirillado"  class="form-control" id="red_alcantirillado">
                                                <option value="">SELECCIONA</option>
                                                <option value="FUNCIONA">FUNCIONA</option>
                                                <option value="CON RIESGO">CON RIESGO</option>
                                                <option value="NO FUNCIONA">NO FUNCIONA</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Red de energía eléctrica</label>
                                            <select name="red_energia"  class="form-control" id="red_energia">
                                                <option value="">SELECCIONA</option>
                                                <option value="FUNCIONA">FUNCIONA</option>
                                                <option value="CON RIESGO">CON RIESGO</option>
                                                <option value="NO FUNCIONA">NO FUNCIONA</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="">Comunicación</label>
                                            <select name="comunicacion"  class="form-control" id="comunicacion">
                                                <option value="">SELECCIONA</option>
                                                <option value="FUNCIONA">FUNCIONA</option>
                                                <option value="CON RIESGO">CON RIESGO</option>
                                                <option value="NO FUNCIONA">NO FUNCIONA</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <legend>En vivienda</legend>
                                        <div class="col-md-6">
                                            <label for="">Deterioro de las condiciones de higiene</label>
                                            <select name="deterioro_vivienda"  class="form-control" id="deterioro_vivienda">
                                                <option value="">SELECCIONA</option>
                                                <option value="1">SI</option>
                                                <option value="2">NO</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="">Afectadas</label>
                                            <select name="afectadas"  class="form-control" id="afectadas">
                                                <option value="">SELECCIONA</option>
                                                <option value="NINGUNA">NINGUNA</option>
                                                <option value="ALGUNAS">ALGUNAS</option>
                                                <option value="TODAS">TODAS</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" onclick="setLineas()" class="btn btn-primary">Guardar</button>
                            </form>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="terminar_tab" aria-labelledby="terminar-tab">
                            <form method="POST" role="form">
                                <div class="form-group">
                                    <div class="row">
                                        <legend>Para terminar</legend>
                                    </div>
                                    <div class="row">
                                        <label for="">Comentarios</label>
                                        <textarea name="comentarios" id="comentarios_terminar" class="form-control" rows="3" required="required"></textarea>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="">Evaluador</label>
                                            <input type="text" class="form-control" id="evaluador" name="evaluador">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">Autoridad</label>
                                            <input type="text" class="form-control" id="autoridad" name="autoridad">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="">UEYD</label>
                                            <input type="text" class="form-control" id="ueyd" name="ueyd">
                                        </div>
                                    </div>
                                </div>
                                <button type="button" onclick="setTodo()" class="btn btn-primary">Guardar todo y Enviar</button>
                            </form>
                        </div>
                    </div>
                </div>-->
            </div>

            <h2><legend>Ingresa información previa para poder evaluar</legend></h2>
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Centro de salud</label>
                            <input type="text" class="form-control" id="centro" name="centro" readonly value="<?php echo $this->session->userdata('usuario'); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Municipio</label>
                            <select name="municipio" class="form-control" id="municipio">
                                <option value="Colima">Colima</option>
                                <option value="Comala">Comala</option>
                                <option value="Coquimatlan">Coquimatlan</option>
                                <option value="Cuahútemoc">Cuahútemoc</option>
                                <option value="Villa de Alvarez">Villa de Álvarez</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Estado</label>
                            <input type="text" class="form-control" id="estado" name="estado" readonly value="Colima">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Jurisdicción</label>
                            <select name="jurisdiccion"  class="form-control" id="jurisdiccion">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">Fecha</label>
                            <input type="date" class="form-control" id="fecha" name="fecha" placeholder="Ingresa la fecha">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">Morbilidad preexistente</label>
                            <select name="morbilidad" class="form-control" id="morbilidad">
                                <option value="">Seleccione</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">Densisdad de población</label>
                            <select name="densidad" class="form-control" id="densidad">
                                <option value="">Seleccione</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Croquis del lugar afetado</label>
                            <select name="croquis" class="form-control" id="croquis">
                                <option value="">Seleccione</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Infraestrutura de salud y sanitaria</label>
                            <select name="infraestructura" class="form-control" id="infraestructuratipo">
                                <option value="">Seleccione</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <legend>Descripción del Fenomeno</legend>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Tipo</label>
                            <textarea class="form-control" id="tipo" name="tipo" rows="4" cols="50" maxlength="200"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Caracteristica</label>
                            <textarea class="form-control" id="caracteristica" name="caracteristica" rows="4" cols="50" maxlength="200"></textarea>
                        </div>
                    </div>
                </div>
            <hr>
            <h2><legend>Condiciones en salud</legend></h2>
                <legend>Mortalidad</legend>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">¿Existe?</label>
                            <select name="existe_mort"  class="form-control" id="existe_mort">
                                <option value="">SELECCIONA</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="">¿Cuántos?</label>
                            <div class="radio" id="cuan_mort">
                                <label class="radio-inline"><input type="radio" id="cuan_1_mort" name="cuan_morta" value="DE 1 A 4">De 1 a 4</label>
                                <label class="radio-inline"><input type="radio" id="cuan_2_mort" name="cuan_morta" value="DE 5 A 19">De 5 a 19</label>
                                <label class="radio-inline"><input type="radio" id="cuan_3_mort" name="cuan_morta" value="DE 20 Y MAS">De 20 y más</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    Comentario
                    <textarea class="form-control" id="comentario_mort" name="comentario_mort" rows="4" cols="50" maxlength="200"></textarea>
                </div>
                <legend>Morbilidad</legend>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">¿Existe?</label>
                            <select name="existe_morb"  class="form-control" id="existe_morb">
                                <option value="">SELECCIONA</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="">¿Cuántos?</label>
                            <div class="radio" id="cuan_morb">
                                <label class="radio-inline"><input type="radio" id="cuan_1_morb" name="cuan_morbi" value="DE 1 A 4">De 1 a 4</label>
                                <label class="radio-inline"><input type="radio" id="cuan_2_morb" name="cuan_morbi" value="DE 5 A 19">De 5 a 19</label>
                                <label class="radio-inline"><input type="radio" id="cuan_3_morb" name="cuan_morbi" value="DE 20 Y MAS">De 20 y más</label>
                        </div></div>
                    </div>
                </div>
                <div class="row">
                    Comentario
                    <textarea class="form-control" id="comentario_morb" name="comentario_morb" rows="4" cols="50" maxlength="200"></textarea>
                </div>
            <hr>
            <h2><legend>Condiciones en la infraestructura en salud</legend></h2>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Tipo</label>
                            <select name="existe_mort"  class="form-control" id="tipo_existe_mort">
                                <option value="">SELECCIONA</option>
                                <option value="C.S. RURAL">C.S. RURAL</option>
                                <option value="C.S. URBANO">C.S. URBANO</option>
                                <option value="HOSPITAL">HOSPITAL</option>
                                <option value="CASA">CASA DE SALUD</option>
                                <option value="OFICINA">OFICINA</option>
                                <option value="UNIDAD MOVIL">UNIDAD MOVIL</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Problemas</label>
                            <div class="radio" id="problemas_panel">
                                <label class="radio-inline"><input type="radio" id="sin_da" name="problemas" value="1">Sin daños</label>
                                <label class="radio-inline"><input type="radio" id="con_da" name="problemas" value="2">Con daños y funciona</label>
                                <label class="radio-inline"><input type="radio" id="destru" name="problemas" value="3">Destruida</label>
                            </div>
                        </div>
                    </div>
                </div>
            <hr>
            <h2><legend>Condiciones en personal afectado</legend></h2>
                <legend>Area médica</legend>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">¿Con daños?</label>
                            <select name="existe_mort"  class="form-control" id="existe_danos_medica">
                                <option value="">SELECCIONA</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">¿Cúantos lesionados?</label>
                            <input type="number" class="form-control" id="cuantos_lesionados_medica" name="cuantos_lesionados_medica">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">¿Cúantas defunciones?</label>
                            <input type="number" class="form-control" id="cuantos_defunciones_medica" name="cuantos_defunciones_medica">
                        </div>
                    </div>
                </div>
                <legend>Area enfermería</legend>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">¿Con daños?</label>
                            <select name="existe_mort"  class="form-control" id="existe_danos_enfermeria">
                                <option value="">SELECCIONA</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">¿Cúantos lesionados?</label>
                            <input type="number" class="form-control" id="cuantos_lesionados_enfermeria" name="cuantos_lesionados_enfermeria">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">¿Cúantas defunciones?</label>
                            <input type="number" class="form-control" id="cuantos_defunciones_enfermeria" name="cuantos_defunciones_enfermeria">
                        </div>
                    </div>
                </div>
                <legend>Otro personal</legend>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">¿Con daños?</label>
                            <select name="existe_mort" class="form-control" id="existe_danos_personal">
                                <option value="">SELECCIONA</option>
                                <option value="SI">SI</option>
                                <option value="NO">NO</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">¿Cúantos lesionados?</label>
                            <input type="number" class="form-control" id="cuantos_lesionados_personal" name="cuantos_lesionados_personal">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">¿Cúantas defunciones?</label>
                            <input type="number" class="form-control" id="cuantos_defunciones_personal" name="cuantos_defunciones_personal">
                        </div>
                    </div>
                </div>
            <hr>
            <h2><legend>Problemas en lineas Vítales</legend></h2>
                <div class="row">
                    <div class="col-md-3">
                        <label for="">Red de agua potable</label>
                        <select name="red_agua"  class="form-control" id="red_agua">
                            <option value="">SELECCIONA</option>
                            <option value="FUNCIONA">FUNCIONA</option>
                            <option value="CON RIESGO">CON RIESGO</option>
                            <option value="NO FUNCIONA">NO FUNCIONA</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="">Red de alcantarillado</label>
                        <select name="red_alcantirillado"  class="form-control" id="red_alcantirillado">
                            <option value="">SELECCIONA</option>
                            <option value="FUNCIONA">FUNCIONA</option>
                            <option value="CON RIESGO">CON RIESGO</option>
                            <option value="NO FUNCIONA">NO FUNCIONA</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="">Red de energía eléctrica</label>
                        <select name="red_energia"  class="form-control" id="red_energia">
                            <option value="">SELECCIONA</option>
                            <option value="FUNCIONA">FUNCIONA</option>
                            <option value="CON RIESGO">CON RIESGO</option>
                            <option value="NO FUNCIONA">NO FUNCIONA</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="">Comunicación</label>
                        <select name="comunicacion"  class="form-control" id="comunicacion">
                            <option value="">SELECCIONA</option>
                            <option value="TERRESTRE">TERRESTRE</option>
                            <option value="RADIO">RADIO</option>
                            <option value="AEREA">AEREA</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <legend>En vivienda</legend>
                    <div class="col-md-6">
                        <label for="">Deterioro de las condiciones de higiene</label>
                        <select name="deterioro_vivienda"  class="form-control" id="deterioro_vivienda">
                            <option value="">SELECCIONA</option>
                            <option value="SI">SI</option>
                            <option value="NO">NO</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="">Afectadas</label>
                        <select name="afectadas"  class="form-control" id="afectadas">
                            <option value="">SELECCIONA</option>
                            <option value="NINGUNA">NINGUNA</option>
                            <option value="ALGUNAS">ALGUNAS</option>
                            <option value="TODAS">TODAS</option>
                        </select>
                    </div>
                </div>
            <hr>
            <h2><legend>Para terminar</legend></h2>
                <div class="row">
                    <label for="">Comentarios</label>
                    <textarea name="comentarios" id="comentarios_terminar" class="form-control" rows="3" required="required"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label for="">Evaluador</label>
                        <input type="text" class="form-control" id="evaluador" name="evaluador">
                    </div>
                    <div class="col-md-4">
                        <label for="">Autoridad</label>
                        <input type="text" class="form-control" id="autoridad" name="autoridad">
                    </div>
                    <div class="col-md-4">
                        <label for="">UEYD</label>
                        <input type="text" class="form-control" id="ueyd" name="ueyd">
                    </div>
                </div>
                <div class="row">
                    <br>
                   <button type="button" onclick="setTodo()" class="btn btn-primary">Guardar todo y Enviar</button>
                </div>

        </div>
     </div>
    <!-- /.container -->
</section>
<script type="text/javascript">
    var centro, municipio, estado, jurisdiccion, fecha, morbilidad, densidad, croquis, infraestructuratipo, caracteristica, tipo;
    var cuan_morta = "", existe_mort, existe_morb, cuan_morbi = "", comentario_mort, comentario_morb;
    var validado_previa = true, validado_infraestructura = true, validado_lineas = true, validado_emergencia = true, validado_danos = true, validado_todo = true;
    var tipo_infra, problemas="";
    var existe_danos_medica, cuantos_lesionados_medica, cuantos_defunciones_medica, existe_danos_enfermeria, cuantos_lesionados_enfermeria, cuantos_defunciones_enfermeria, existe_danos_personal, cuantos_lesionados_personal, cuantos_defunciones_personal;
    var red_agua, red_alcantirillado, red_energia, comunicacion, deterioro_vivienda, afectadas;
    var comentarios_terminar, evaluador, autoridad, ueyd;
    
    function setTodo()
    {
        validado_todo = true;
        red_agua = $("#red_agua").val();
        red_alcantirillado = $("#red_alcantirillado").val();
        red_energia = $("#red_energia").val();
        comunicacion = $("#comunicacion").val();
        deterioro_vivienda = $("#deterioro_vivienda").val();
        afectadas = $("#afectadas").val();
        existe_danos_medica = $("#existe_danos_medica").val();
        cuantos_lesionados_medica = $("#cuantos_lesionados_medica").val();
        cuantos_defunciones_medica = $("#cuantos_defunciones_medica").val();
        existe_danos_enfermeria = $("#existe_danos_enfermeria").val();
        cuantos_lesionados_enfermeria = $("#cuantos_lesionados_enfermeria").val();
        cuantos_defunciones_enfermeria = $("#cuantos_defunciones_enfermeria").val();
        existe_danos_personal = $("#existe_danos_personal").val();
        cuantos_lesionados_personal = $("#cuantos_lesionados_personal").val();
        cuantos_defunciones_personal = $("#cuantos_defunciones_personal").val();
        tipo_infra = $("#tipo_existe_mort").val();
        if($("#sin_da").prop("checked"))
            problemas = $("#sin_da").val();
        else if($("#con_da").prop("checked"))
            problemas = $("#con_da").val();
        else if($("#destru").prop("checked"))
            problemas = $("#destru").val();
        existe_mort = $("#existe_mort").val();
        if($("#cuan_1_mort").prop("checked"))
            cuan_morta = $("#cuan_1_mort").val();
        else if($("#cuan_2_mort").prop("checked"))
            cuan_morta = $("#cuan_2_mort").val();
        else if($("#cuan_3_mort").prop("checked"))
            cuan_morta = $("#cuan_3_mort").val();
        existe_morb = $("#existe_morb").val();
        if($("#cuan_1_morb").prop("checked"))
            cuan_morbi = $("#cuan_1_morb").val();
        else if($("#cuan_2_morb").prop("checked"))
            cuan_morbi = $("#cuan_2_morb").val();
        else if($("#cuan_3_morb").prop("checked"))
            cuan_morbi = $("#cuan_3_morb").val();
        comentario_mort = $("#comentario_mort").val();
        comentario_morb = $("#comentario_morb").val();
        centro = $("#centro").val();
        municipio = $("#municipio").val();
        estado = $("#estado").val();
        jurisdiccion = $("#jurisdiccion").val();
        fecha = $("#fecha").val();
        morbilidad = $("#morbilidad").val();
        densidad =$("#densidad").val();
        croquis=$("#croquis").val();
        infraestructuratipo=$("#infraestructuratipo").val();
        tipo=$("#tipo").val();
        caracteristica=$("#caracteristica").val();
        comentarios_terminar = $("#comentarios_terminar").val();
        evaluador = $("#evaluador").val();
        autoridad = $("#autoridad").val();
        ueyd = $("#ueyd").val();
        debugger
        if(ueyd == "")
        {
            validado_todo=false;
            $('#s_ueyd').remove();
            $('#ueyd').animate({scrollTop:0}, 1000);
            $('#ueyd').focus();
            $('#ueyd').parent().addClass('has-error');
            $('#ueyd').parent().append('<div class="text-danger" id="s_ueyd">Escribe el UEYD</div>');
        }
        else
        {
            $('#s_ueyd').remove();
            $('#ueyd').parent().removeClass('has-error');
        }
        if(autoridad == "")
        {
            validado_todo=false;
            $('#s_autoridad').remove();
            $('#autoridad').animate({scrollTop:0}, 1000);
            $('#autoridad').focus();
            $('#autoridad').parent().addClass('has-error');
            $('#autoridad').parent().append('<div class="text-danger" id="s_autoridad">Escribe la autoridad</div>');
        }
        else
        {
            $('#s_autoridad').remove();
            $('#autoridad').parent().removeClass('has-error');
        }
        if(evaluador == "")
        {
            validado_todo=false;
            $('#s_evaluador').remove();
            $('#evaluador').animate({scrollTop:0}, 1000);
            $('#evaluador').focus();
            $('#evaluador').parent().addClass('has-error');
            $('#evaluador').parent().append('<div class="text-danger" id="s_evaluador">Escribe el evaluador</div>');
        }
        else
        {
            $('#s_evaluador').remove();
            $('#evaluador').parent().removeClass('has-error');
        }
        if(comentarios_terminar == "")
        {
            validado_todo=false;
            $('#s_comentarios_terminar').remove();
            $('#comentarios_terminar').animate({scrollTop:0}, 1000);
            $('#comentarios_terminar').focus();
            $('#comentarios_terminar').parent().addClass('has-error');
            $('#comentarios_terminar').parent().append('<div class="text-danger" id="s_comentarios_terminar">Escribe comentarios finales</div>');
        }
        else
        {
            $('#s_comentarios_terminar').remove();
            $('#comentarios_terminar').parent().removeClass('has-error');
        }
        if(caracteristica=="")
        {
            validado_todo = false;
            $('#s_caracteristica').remove();
            $('#caracteristica').animate({scrollTop:0}, 1000);
            $('#caracteristica').focus();
            $('#caracteristica').parent().addClass('has-error');
            $('#caracteristica').parent().parent().append('<div class="text-danger" id="s_caracteristica">Escriba una caracteristica de la emergencia</div>');
        }
        else
        {
            $('#s_caracteristica').remove();
            $('#caracteristica').parent().removeClass('has-error');
        }
        if(tipo=="")
        {
            validado_todo = false;
            $('#s_tipo').remove();
            $('#tipo').animate({scrollTop:0}, 1000);
            $('#tipo').focus();
            $('#tipo').parent().addClass('has-error');
            //document.getElementById('tarjeta').setCustomValidity('Este RFC ya esta ocupado');
            $('#tipo').parent().parent().append('<div class="text-danger" id="s_tipo">Escriba el tipo de emergencia</div>');
        }
        else
        {
            $('#s_tipo').remove();
            $('#tipo').parent().removeClass('has-error');
        }
        if(infraestructuratipo=="")
        {
            validado_todo = false;
            $('#s_infraestructuratipo').remove();
            $('#infraestructuratipo').animate({scrollTop:0}, 1000);
            $('#infraestructuratipo').focus();
            $('#infraestructuratipo').parent().addClass('has-error');
            //document.getElementById('tarjeta').setCustomValidity('Este RFC ya esta ocupado');
            $('#infraestructuratipo').parent().parent().append('<div class="text-danger" id="s_infraestructuratipo">Seleccione si existe infraestructura de salud y sanitaria</div>');
        }
        else
        {
            $('#s_infraestructuratipo').remove();
            $('#infraestructuratipo').parent().removeClass('has-error');
        }
        if(croquis=="")
        {
            validado_todo = false;
            $('#s_croquis').remove();
            $('#croquis').animate({scrollTop:0}, 1000);
            $('#croquis').focus();
            $('#croquis').parent().addClass('has-error');
            //document.getElementById('tarjeta').setCustomValidity('Este RFC ya esta ocupado');
            $('#croquis').parent().parent().append('<div class="text-danger" id="s_croquis">Seleccione si existe croquis del lugar afectado</div>');
        }
        else
        {
            $('#s_croquis').remove();
            $('#croquis').parent().removeClass('has-error');
        }
        if(densidad=="")
        {
            validado_todo = false;
            $('#s_densidad').remove();
            $('#densidad').animate({scrollTop:0}, 1000);
            $('#densidad').focus();
            $('#densidad').parent().addClass('has-error');
            //document.getElementById('tarjeta').setCustomValidity('Este RFC ya esta ocupado');
            $('#densidad').parent().parent().append('<div class="text-danger" id="s_densidad">Seleccione si existe densidad</div>');
        }
        else
        {
            $('#s_densidad').remove();
            $('#densidad').parent().removeClass('has-error');
        }
        if(morbilidad=="")
        {
            validado_todo = false;
            $('#s_morbilidad').remove();
            $('#morbilidad').animate({scrollTop:0}, 1000);
            $('#morbilidad').focus();
            $('#morbilidad').parent().addClass('has-error');
            //document.getElementById('tarjeta').setCustomValidity('Este RFC ya esta ocupado');
            $('#morbilidad').parent().parent().append('<div class="text-danger" id="s_morbilidad">Seleccione si existe morbilidad</div>');
        }
        else
        {
            $('#s_morbilidad').remove();
            $('#morbilidad').parent().removeClass('has-error');
        }
        if(fecha=="")
        {
            validado_todo = false;
            $('#s_fecha').remove();
            $('#fecha').animate({scrollTop:0}, 1000);
            $('#fecha').focus();
            $('#fecha').parent().addClass('has-error');
            //document.getElementById('tarjeta').setCustomValidity('Este RFC ya esta ocupado');
            $('#fecha').parent().parent().append('<div class="text-danger" id="s_fecha">Seleccione una fecha</div>');
        }
        else
        {
            $('#s_fecha').remove();
            $('#fecha').parent().removeClass('has-error');
        }
        if(comentario_morb == "")
        {
            validado_todo=false;
            $('#s_comentario_morb').remove();
            $('#comentario_morb').animate({scrollTop:0}, 1000);
            $('#comentario_morb').focus();
            $('#comentario_morb').parent().addClass('has-error');
            $('#comentario_morb').parent().append('<div class="text-danger" id="s_comentario_morb">Escribe comentarios para la morbilidad</div>');
        }
        else
        {
            $('#s_comentario_morb').remove();
            $('#comentario_morb').parent().removeClass('has-error');
        }       
        if(cuan_morbi == "")
        {
            validado_todo=false;
            $('#s_cuan_morb').remove();
            $('#cuan_morb').animate({scrollTop:0}, 1000);
            $('#cuan_morb').parent().parent().append('<div class="text-danger" id="s_cuan_morb">Seleccione cuantas morbilidades existen</div>');
        }
        else
            $('#s_cuan_morb').remove();
        if(existe_morb == "")
        {
            validado_todo=false;
            $('#s_existe_morb').remove();
            $('#existe_morb').animate({scrollTop:0}, 1000);
            $('#existe_morb').focus();
            $('#existe_morb').parent().addClass('has-error');
            $('#existe_morb').parent().parent().append('<div class="text-danger" id="s_existe_morb">Seleccione la morbilidad</div>');
        }
        else
        {
            $('#s_existe_morb').remove();
            $('#existe_morb').parent().removeClass('has-error');
        }
        if(comentario_mort == "")
        {
            validado_todo=false;
            $('#s_comentario_mort').remove();
            $('#comentario_mort').animate({scrollTop:0}, 1000);
            $('#comentario_mort').focus();
            $('#comentario_mort').parent().addClass('has-error');
            $('#comentario_mort').parent().append('<div class="text-danger" id="s_comentario_mort">Escribe comentarios para la mortalidad</div>');
        }
        else
        {
            $('#s_comentario_mort').remove();
            $('#comentario_mort').parent().removeClass('has-error');
        }
        if(cuan_morta == "")
        {
            validado_todo=false;
            $('#s_cuan_morta').remove();
            $('#cuan_mort').animate({scrollTop:0}, 1000);
            $('#cuan_mort').parent().parent().append('<div class="text-danger" id="s_cuan_morta">Seleccione cuantas mortalidades existen</div>');
        }
        else
            $('#s_cuan_morta').remove();
        if(existe_mort == "")
        {
            validado_todo=false;
            $('#s_existe_mort').remove();
            $('#existe_mort').animate({scrollTop:0}, 1000);
            $('#existe_mort').focus();
            $('#existe_mort').parent().addClass('has-error');
            $('#existe_mort').parent().parent().append('<div class="text-danger" id="s_existe_mort">Seleccione la mortalidad</div>');
        }
        else
        {
            $('#s_existe_mort').remove();
            $('#existe_mort').parent().removeClass('has-error');
        }
        if(tipo_infra=="")
        {
            validado_todo = false;
             $('#s_tipo_existe_mort').remove();
            $('#tipo_existe_mort').animate({scrollTop:0}, 1000);
            $('#tipo_existe_mort').focus();
            $('#tipo_existe_mort').parent().addClass('has-error');
            //document.getElementById('tarjeta').setCustomValidity('Este RFC ya esta ocupado');
            $('#tipo_existe_mort').parent().parent().append('<div class="text-danger" id="s_tipo_existe_mort">Seleccione el tipo de infraestructura</div>');
        }
        else
        {
            $('#s_tipo_existe_mort').remove();     
            $('#tipo_existe_mort').parent().removeClass('has-error');
        }
        if(problemas=="")
        {
            validado_todo = false;
            $('#s_problemas_panel').remove();
            $('#problemas_panel').animate({scrollTop:0}, 1000);
            $('#problemas_panel').parent().parent().append('<div class="text-danger" id="s_problemas_panel">Seleccione el tipo de problema de la infraestructura</div>');
        }
        else
            $('#s_problemas_panel').remove();
        if(cuantos_defunciones_personal == "")
        {
            validado_todo = false;
            $('#s_cuantos_defunciones_personal').remove();
            $('#cuantos_defunciones_personal').animate({scrollTop:0}, 1000);
            $('#cuantos_defunciones_personal').focus();
            $('#cuantos_defunciones_personal').parent().addClass('has-error');
            $('#cuantos_defunciones_personal').parent().parent().append('<div class="text-danger" id="s_cuantos_defunciones_personal">Indique cuantas defunciones hay</div>');
        }
        else
        {
            $('#s_cuantos_defunciones_personal').remove();
            $('#cuantos_defunciones_personal').parent().removeClass('has-error');
        }
        if(cuantos_lesionados_personal == "")
        {
            validado_todo = false;
            $('#s_cuantos_lesionados_personal').remove();
            $('#cuantos_lesionados_personal').animate({scrollTop:0}, 1000);
            $('#cuantos_lesionados_personal').focus();
            $('#cuantos_lesionados_personal').parent().addClass('has-error');
            $('#cuantos_lesionados_personal').parent().parent().append('<div class="text-danger" id="s_cuantos_lesionados_personal">Indique cuatos lesionados existen</div>');
        }
        else
        {
            $('#s_cuantos_lesionados_personal').remove();
            $('#cuantos_lesionados_personal').parent().removeClass('has-error');
        }
        if(existe_danos_personal == "")
        {
            validado_todo = false;
            $('#s_existe_danos_personal').remove();
            $('#existe_danos_personal').animate({scrollTop:0}, 1000);
            $('#existe_danos_personal').focus();
            $('#existe_danos_personal').parent().addClass('has-error');
            $('#existe_danos_personal').parent().parent().append('<div class="text-danger" id="s_existe_danos_personal">Seleccione si hay daños en el area medica</div>');
        }
        else
        {
            $('#s_existe_danos_personal').remove();
            $('#existe_danos_personal').parent().removeClass('has-error');
        }
        if(cuantos_defunciones_enfermeria == "")
        {
            validado_todo = false;
            $('#s_cuantos_defunciones_enfermeria').remove();
            $('#cuantos_defunciones_enfermeria').animate({scrollTop:0}, 1000);
            $('#cuantos_defunciones_enfermeria').focus();
            $('#cuantos_defunciones_enfermeria').parent().addClass('has-error');
            $('#cuantos_defunciones_enfermeria').parent().parent().append('<div class="text-danger" id="s_cuantos_defunciones_enfermeria">Indique cuantas defunciones hay</div>');
        }
        else
        {
            $('#s_cuantos_defunciones_enfermeria').remove();
            $('#cuantos_defunciones_enfermeria').parent().removeClass('has-error');
        }
        if(cuantos_lesionados_enfermeria == "")
        {
            validado_todo = false;
            $('#s_cuantos_lesionados_enfermeria').remove();
            $('#cuantos_lesionados_enfermeria').animate({scrollTop:0}, 1000);
            $('#cuantos_lesionados_enfermeria').focus();
            $('#cuantos_lesionados_enfermeria').parent().addClass('has-error');
            $('#cuantos_lesionados_enfermeria').parent().parent().append('<div class="text-danger" id="s_cuantos_lesionados_enfermeria">Indique cuatos lesionados existen</div>');
        }
        else
        {
            $('#s_cuantos_lesionados_enfermeria').remove();
            $('#cuantos_lesionados_enfermeria').parent().removeClass('has-error');
        }
        if(existe_danos_enfermeria == "")
        {
            validado_todo = false;
            $('#s_existe_danos_enfermeria').remove();
            $('#existe_danos_enfermeria').animate({scrollTop:0}, 1000);
            $('#existe_danos_enfermeria').focus();
            $('#existe_danos_enfermeria').parent().addClass('has-error');
            $('#existe_danos_enfermeria').parent().parent().append('<div class="text-danger" id="s_existe_danos_enfermeria">Seleccione si hay daños en el area medica</div>');
        }
        else
        {
            $('#s_existe_danos_enfermeria').remove();
            $('#existe_danos_enfermeria').parent().removeClass('has-error');
        }   
        if(cuantos_defunciones_medica == "")
        {
            validado_todo = false;
            $('#s_cuantos_defunciones_medica').remove();
            $('#cuantos_defunciones_medica').animate({scrollTop:0}, 1000);
            $('#cuantos_defunciones_medica').focus();
            $('#cuantos_defunciones_medica').parent().addClass('has-error');
            $('#cuantos_defunciones_medica').parent().parent().append('<div class="text-danger" id="s_cuantos_defunciones_medica">Indique cuantas defunciones hay</div>');
        }
        else
        {
            $('#s_cuantos_defunciones_medica').remove();
            $('#cuantos_defunciones_medica').parent().removeClass('has-error');
        }
        if(cuantos_lesionados_medica == "")
        {
            validado_todo = false;
            $('#s_cuantos_lesionados_medica').remove();
            $('#cuantos_lesionados_medica').animate({scrollTop:0}, 1000);
            $('#cuantos_lesionados_medica').focus();
            $('#cuantos_lesionados_medica').parent().addClass('has-error');
            $('#cuantos_lesionados_medica').parent().parent().append('<div class="text-danger" id="s_cuantos_lesionados_medica">Indique cuatos lesionados existen</div>');
        }
        else
        {
            $('#s_cuantos_lesionados_medica').remove();
            $('#cuantos_lesionados_medica').parent().removeClass('has-error');
        }
        if(existe_danos_medica == "")
        {
            validado_todo = false;
            $('#s_existe_danos_medica').remove();
            $('#existe_danos_medica').animate({scrollTop:0}, 1000);
            $('#existe_danos_medica').focus();
            $('#existe_danos_medica').parent().addClass('has-error');
            $('#existe_danos_medica').parent().parent().append('<div class="text-danger" id="s_existe_danos_medica">Seleccione si hay daños en el area medica</div>');
        }
        else
        {
            $('#s_existe_danos_medica').remove();
            $('#existe_danos_medica').parent().removeClass('has-error');
        }
        if(afectadas == "")
        {
            validado_todo = false;
            $('#s_afectadas').remove();
            $('#afectadas').animate({scrollTop:0}, 1000);
            $('#afectadas').focus();
            $('#afectadas').parent().addClass('has-error');
            $('#afectadas').parent().append('<div class="text-danger" id="s_afectadas">Indique problemas en esta linea vital</div>');
        }
        else
        {
            $('#s_afectadas').remove();
            $('#afectadas').parent().removeClass('has-error');
        }
        if(deterioro_vivienda == "")
        {
            validado_todo = false;
            $('#s_deterioro_vivienda').remove();
            $('#deterioro_vivienda').animate({scrollTop:0}, 1000);
            $('#deterioro_vivienda').focus();
            $('#deterioro_vivienda').parent().addClass('has-error');
            $('#deterioro_vivienda').parent().append('<div class="text-danger" id="s_deterioro_vivienda">Indique problemas en esta linea vital</div>');
        }
        else
        {
            $('#s_deterioro_vivienda').remove();
            $('#deterioro_vivienda').parent().removeClass('has-error');
        }
        if(comunicacion == "")
        {
            validado_todo = false;
            $('#s_comunicacion').remove();
            $('#comunicacion').animate({scrollTop:0}, 1000);
            $('#comunicacion').focus();
            $('#comunicacion').parent().addClass('has-error');
            $('#comunicacion').parent().append('<div class="text-danger" id="s_comunicacion">Indique problemas en esta linea vital</div>');
        }
        else
        {
            $('#s_comunicacion').remove();
            $('#comunicacion').parent().removeClass('has-error');
        }
        if(red_energia == "")
        {
            validado_todo = false;
            $('#s_red_energia').remove();
            $('#red_energia').animate({scrollTop:0}, 1000);
            $('#red_energia').focus();
            $('#red_energia').parent().addClass('has-error');
            $('#red_energia').parent().append('<div class="text-danger" id="s_red_energia">Indique problemas en esta linea vital</div>');
        }
        else
        {
            $('#s_red_energia').remove();
            $('#red_energia').parent().removeClass('has-error');
        }
        if(red_alcantirillado == "")
        {
            validado_todo = false;
            $('#s_red_alcantirillado').remove();
            $('#red_alcantirillado').animate({scrollTop:0}, 1000);
            $('#red_alcantirillado').focus();
            $('#red_alcantirillado').parent().addClass('has-error');
            $('#red_alcantirillado').parent().append('<div class="text-danger" id="s_red_alcantirillado">Indique problemas en esta linea vital</div>');
        }
        else
        {
            $('#s_red_alcantirillado').remove();
            $('#red_alcantirillado').parent().removeClass('has-error');
        }
        if(red_agua == "")
        {
            validado_todo = false;
            $('#s_red_agua').remove();
            $('#red_agua').animate({scrollTop:0}, 1000);
            $('#red_agua').focus();
            $('#red_agua').parent().addClass('has-error');
            $('#red_agua').parent().append('<div class="text-danger" id="s_red_agua">Indique problemas en esta linea vital</div>');
        }
        else
        {
            $('#s_red_agua').remove();
            $('#red_agua').parent().removeClass('has-error');
        }
        var values=fecha.split("-");
        fecha = values[2]+"/"+values[1]+"/"+values[0];
        debugger
        if(validado_todo)
        {
            $.ajax({
                url: 'http://hectormanzo.com/seidud/inicio/guardar',
                type: 'POST',
                dataType: 'json',
                data: {
                    centro: centro.toUpperCase(),
                    municipio: municipio.toUpperCase(),
                    estado: estado.toUpperCase(),
                    jurisdiccion: jurisdiccion,
                    fecha: fecha,
                    morbilidad: morbilidad,
                    densidad: densidad,
                    croquis: croquis,
                    infraestructuratipo: infraestructuratipo,
                    caracteristica: caracteristica.toUpperCase(),
                    tipo: tipo.toUpperCase(),
                    cuan_morta: cuan_morta,
                    existe_mort: existe_mort,
                    existe_morb: existe_morb,
                    cuan_morbi: cuan_morbi,
                    comentario_mort: comentario_mort.toUpperCase(),
                    comentario_morb: comentario_morb.toUpperCase(),
                    tipo_infra: tipo_infra,
                    problemas: problemas,
                    existe_danos_medica: existe_danos_medica,
                    cuantos_lesionados_medica: cuantos_lesionados_medica,
                    cuantos_defunciones_medica: cuantos_defunciones_medica,
                    existe_danos_enfermeria: existe_danos_enfermeria,
                    cuantos_lesionados_enfermeria: cuantos_lesionados_enfermeria,
                    cuantos_defunciones_enfermeria: cuantos_defunciones_enfermeria,
                    existe_danos_personal: existe_danos_personal,
                    cuantos_lesionados_personal: cuantos_lesionados_personal,
                    cuantos_defunciones_personal: cuantos_defunciones_personal,
                    red_agua: red_agua,
                    red_alcantirillado: red_alcantirillado,
                    red_energia: red_energia,
                    comunicacion: comunicacion,
                    deterioro_vivienda: deterioro_vivienda,
                    afectadas: afectadas,
                    comentarios_terminar: comentarios_terminar.toUpperCase(),
                    evaluador: evaluador.toUpperCase(),
                    autoridad: autoridad.toUpperCase(),
                    ueyd: ueyd.toUpperCase()
                },
            })
            .done(function(data) {
                console.log("success");
                console.log(data);
                 alert("Datos guardados exitosamente");
                 window.location.href = "http://hectormanzo.com/seidud/";
            })
            .fail(function(data) {
                console.log("error");
                alert("Pude guardar");
                //window.location.href = "http://tesis.serlimcova.mx/";
            })
            .always(function(data) {
                console.log("complete");
            });
        }
    }
</script>