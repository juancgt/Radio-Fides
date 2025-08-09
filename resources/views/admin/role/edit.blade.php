<section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa fa-dashboard"></i> Inicio</a></li>
        <li class="active">Editar</li>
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
                <h3 class="box-title">Editar</h3>
                </div>
                <!-- /.box-header -->
                {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'enviarForm form-horizontal']) !!}
                <div class="box-body " >
                    <p>* Campo requerido</p>
                <!--<form role="form" action="{{route($path_controller.'.store')}}" method="post">-->
                    <!-- text input -->
                    <div class="form-group" id="nombre_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">* Nombre:</label>
                        <div class="col-md-4 ">
                        <input type="text" class="form-control mayuscula" placeholder="Introduzca ..." name="nombre" value="{{$datos->name}}">
                        </div>
                        <span class="help-block error" id="nombre_error"></span>
                    </div>
                    <div class="form-group" id="descripcion_error_div">
                        <label class="col-sm-2 col-md-offset-2 control-label">Descripcion:</label>
                        <div class="col-sm-4">
                        <textarea class="form-control mayuscula" rows="4" placeholder="Introduzca ..." name="descripcion">{{$datos->description}}</textarea>
                        </div>
                        <span class="help-block error" id="descripcion_error"></span>
                    </div>
                   
                    
                   
                    <div class="box-footer">
                        <div class="col-sm-6 col-md-offset-2">
                            <button type="submit" class="btn btn-primary pull-right">Guardar</button>
                        </div>
                    </div>
                <!--</form>-->
                
                </div>
                <!-- /.box-body -->
            {!! Form::close() !!}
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