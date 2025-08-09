<style>
    .thumb{
        height: 150px;
        /*border: 1px solid #000;*/
        margin: 10px 5px 0 0;
    }
    #img{
        text-align:center;
    }
</style>
<section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa fa-user-plus"></i> Inicio</a></li>
        <li class="active">Crear</li>
        <!--<li class="active">Data tables</li>-->
      </ol>
    </section>
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
            {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'enviarForm','enctype'=>'multipart/form-data']) !!}
            
            <div class="box box-primary">
                <div class="box-header with-border">
                <h3 class="box-title">Registro</h3>
                </div>
                <!-- /.box-header -->
            
            
                <div class="box-body" >
                    <p>* Campo requerido</p>

                
                    <div class="row">
                        <div class="col-md-4 col-md-offset-2">
                            <div class="form-group" id="usuario_error_div">
                                <label class="control-label">* Usuario:</label>
                                <div class="">
                                    <input type="text" class="form-control" placeholder="Introduzca ..." name="usuario" value="{{$user->name}}">
                                </div>
                                <span class="help-block error" id="usuario_error"></span>
                            </div>
                            <div class="form-group" id="contraseña_error_div">
                                <label class="control-label">* Contraseña:</label>
                                <input type="password" class="form-control" placeholder="Introduzca ..." name="contraseña" >
                                <span class="help-block error" id="contraseña_error"></span>
                            </div>
                            <div class="form-group" id="contraseña_confirmation_error_div">
                                <label class="control-label">* Confirmar contraseña:</label>
                                <input type="password" class="form-control" placeholder="Introduzca ..." name="contraseña_confirmation" >
                                <span class="help-block error" id="contraseña_confirmation_error"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group" id="email_error_div">
                                <label class="control-label">* Correo:</label>
                                <input type="email" class="form-control" placeholder="Introduzca ..." name="email" value="{{$user->email}}">
                                <span class="help-block error" id="email_error"></span>
                            </div>
                            <div class="form-group" id="rol_error_div">
                                <label for="rol" class="control-label">* Rol:</label>
                                <select class="form-control selectpicker" name="rol" data-live-search="true">
                                    <option value=""> Seleccione</option>
                                @foreach($roles as $key=>$item)
                                    <?php $bol=false;?>
                                    @foreach($rol as $kkey=>$iitem)
                                        @if($item->id===$iitem->id)
                                            <?php $bol=true;?>
                                        @endif
                                    @endforeach
                                    @if($bol)
                                        <option value="{{$item->id}}" selected>{{$item->name}}</option>
                                    @else
                                        <option value="{{$item->id}}">{{$item->name}}</option>
                                    @endif
                                @endforeach
                                </select>
                                <span class="help-block error" id="rol_error"></span>
                            </div>
                            <div class="form-group" id="item_error_div">
                                <label class="control-label">Numero de Item:</label>
                                <input type="text" class="form-control" placeholder="Introduzca ..." name="item" value="{{$user->item}}">
                                <span class="help-block error" id="item_error"></span>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <!--<div class="box-header with-border">
                            <h3 class="box-title">Perfil</h3>
                        </div>-->
                        <div class="col-md-4 col-md-offset-2">
                            <div class="form-group" id="nombre_error_div">
                                <label class="control-label">* Nombre(s):</label>
                                <div class="">
                                    <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="nombre" value="{{$perfil->nombre}}">
                                </div>
                                <span class="help-block error" id="nombre_error"></span>
                            </div>
                            <div class="form-group" id="apellido_paterno_error_div">
                                <label class="control-label">Apellido Paterno:</label>
                                <div class="">
                                    <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="apellido_paterno" value="{{$perfil->paterno}}">
                                </div>
                                <span class="help-block error" id="apellido_paterno_error"></span>
                            </div>
                            <div class="form-group" id="apellido_materno_error_div">
                                <label class="control-label">Apellido Materno:</label>
                                <div class="">
                                    <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="apellido_materno" value="{{$perfil->materno}}">
                                </div>
                                <span class="help-block error" id="apellido_materno_error"></span>
                            </div>
                            <div class="form-group" id="ci_error_div">
                                <label class="control-label">C.I.:</label>
                                <div class="">
                                    <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="ci" value="{{$perfil->ci}}">
                                </div>
                                <span class="help-block error" id="ci_error"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group" id="direccion_error_div">
                                <label class="control-label">Dirección:</label>
                                <div class="">
                                    <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="direccion" value="{{$perfil->direccion}}">
                                </div>
                                <span class="help-block error" id="direccion_error"></span>
                            </div>
                            <div class="form-group" id="telefono_error_div">
                                <label class="control-label">Telefono:</label>
                                <div class="">
                                    <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="telefono" value="{{$perfil->telefono}}">
                                </div>
                                <span class="help-block error" id="telefono_error"></span>
                            </div>
                            <div class="form-group" id="foto_error_div">
                                <label class="control-label">Foto:</label>
                                <div class="">
                                    <input type="file" class="form-control" placeholder="Introduzca ..." name="foto" id="files">
                                </div>
                                <span class="help-block error" id="foto_error"></span>
                            </div>
                            <div id="img">
                                <output id="list">
                                    @if($perfil->foto!=null)
                                    <img class="thumb" src="data:image/jpeg;base64,{{$perfil->foto}}" alt="Imagen de Usuario">
                                    @else
                                    <img class="thumb" src="../img/incognito.jpg" alt="Imagen de Usuario">
                                    @endif
                                </output>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="box-footer">
                    <div class="col-sm-6 col-md-offset-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
                
            
            </div>
            
            {!! Form::close() !!}
        </div>
    </div>
</section>
<script>
    $(".mayuscula").on("keyup", function () {
        this.value=this.value.toUpperCase();
    })
    $(document).ready(function () {
        $('.selectpicker').selectpicker({
        style: 'btn-default'
        });
        /*$("input").on("keyup", function () {
            this.value=this.value.toUpperCase();
        });*/
    });
    function archivo(evt) {
        var files = evt.target.files; // FileList object

        // Obtenemos la imagen del campo "file".
        for (var i = 0, f; f = files[i]; i++) {
        //Solo admitimos imágenes.
        if (!f.type.match('image.*')) {
            continue;
        }

        var reader = new FileReader();

        reader.onload = (function(theFile) {
            return function(e) {
                // Insertamos la imagen
                document.getElementById("list").innerHTML = ['<img class="thumb" src="', e.target.result,'" title="', escape(theFile.name), '"/>'].join('');
            };
        })(f);

        reader.readAsDataURL(f);
        }
    }

    document.getElementById('files').addEventListener('change', archivo, false);
</script>
