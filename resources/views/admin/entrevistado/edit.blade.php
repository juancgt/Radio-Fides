<section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa  fa-newspaper-o"></i> Inicio</a></li>
        <li class="active">Crear</li>
        <!--<li class="active">Data tables</li>-->
      </ol>
    </section>
<section class="content">
    <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
            <div class="box box-primary">
                <div class="box-header with-border">
                <h3 class="box-title">Registro</h3>
                </div>
                <!-- /.box-header -->
                {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'enviarForm form-horizontal']) !!}
                <div class="box-body">
                    <p>* Campo requerido</p>
                    <div class="form-group" id="nombre_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">* Nombre:</label>
                        <div class="col-md-4 ">
                        <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="nombre" value="{{$datos->nombre}}">
                        </div>
                        <span class="help-block error" id="nombre_error"></span>
                    </div>
                    <div class="form-group" id="apellido_paterno_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">Apellido paterno:</label>
                        <div class="col-md-4 ">
                        <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="apellido_paterno" value="{{$datos->paterno}}">
                        </div>
                        <span class="help-block error" id="apellido_paterno_error"></span>
                    </div>
                    <div class="form-group" id="apellido_materno_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">Apellido materno:</label>
                        <div class="col-md-4 ">
                        <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="apellido_materno" value="{{$datos->materno}}">
                        </div>
                        <span class="help-block error" id="apellido_materno_error"></span>
                    </div>
                    <div class="form-group" id="telefono_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">Telefono:</label>
                        <div class="col-md-4 ">
                        <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="telefono" value="{{$datos->telefono}}">
                        </div>
                        <span class="help-block error" id="telefono_error"></span>
                    </div>
                    <div class="form-group" id="institucion_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">Institucion:</label>
                        <div class="col-md-4 ">
                        <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="institucion" value="{{$datos->institucion}}">
                        </div>
                        <span class="help-block error" id="institucion_error"></span>
                    </div>
                    <div class="form-group" id="cargo_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">Cargo:</label>
                        <div class="col-md-4 ">
                        <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="cargo" value="{{$datos->cargo}}">
                        </div>
                        <span class="help-block error" id="cargo_error"></span>
                    </div>
                    <div class="box-footer">
                        <div class="col-sm-6 col-md-offset-2">
                            <button type="submit" class="btn btn-primary pull-right">Guardar</button>
                        </div>
                    </div>
                
                </div>
                {!! Form::close() !!}
                <!-- /.box-body -->
            
            </div>
        </div>
    </div>
</section>
<script>
/*$(document).ready( function () {
    alert("asdasd");*/
    $(".mayuscula").on("keyup", function () {
        this.value=this.value.toUpperCase();
    })
    /*$("textarea").on("keyup", function () {
        this.value=this.value.toUpperCase();
    })*/
//})
</script>