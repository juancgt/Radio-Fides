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
                {!! Form::open(['route' => [$path_controller.'.update',$id],'method' => 'PATCH','class'=>'enviarForm']) !!}
                
                <div class="box-body pad">
                    <p>* Campo requerido</p>
                    <div class="row">
                        <div class="col-xs-4">
                            <label>* Titulo</label>
                        </div>
                        <div class="col-xs-4">
                            <label>* Categoria</label>
                        </div>
                        <div class="col-xs-4">
                            <label>* Fecha entrevista</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-xs-4" id="titulo_error_div">
                            <textarea name="titulo" class="form-control mayuscula" id=""  rows="6">{{$datos->titulo}}</textarea>
                            
                            <span class="help-block error" id="titulo_error"></span>
                        </div>
                        <div class="form-group col-xs-4" id="categoria_error_div">
                            <select class="form-control selectpicker" name="categoria" data-live-search="true">
                            
                            @foreach($categoria as $key=>$item)
                                @if($item->id==$datos->id_categoria)
                                    <option value="{{$item->id}}" selected>{{$item->id}} - {{$item->nombre}}</option>
                                @else
                                    <option value="{{$item->id}}">{{$item->id}} - {{$item->nombre}}</option>
                                @endif
                                    
                            @endforeach
                            </select>
                            <span class="help-block error" id="categoria_error"></span>
                        </div>
                        <div class="form-group col-xs-4" id="fecha_entrevista_error_div">
                            <input type="date" class="form-control" name="fecha_entrevista" value="{{$datos->fecha_entrevista}}">
                            <span class="help-block error" id="fecha_entrevista_error"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-4">
                            <label>* Lugar</label>
                        </div>
                        <div class="col-xs-4">
                            <label>* Autor</label>
                        </div>
                        <div class="col-xs-4">
                            <label>* Entrevistado</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-xs-4" id="lugar_error_div">
                            <input type="text" class="form-control mayuscula" name="lugar" value="{{$datos->lugar}}">
                            <span class="help-block error" id="lugar_error"></span>
                        </div>
                        <div class="form-group col-xs-4" id="autor_error_div">
                            <select class="form-control selectpicker" name="autor" data-live-search="true">
                            
                            @foreach($autor as $key=>$item)
                                @if($item->id==$datos->id_usuario)
                                <option value="{{$item->id}}" selected>{{$item->perfil->nombre}} {{$item->perfil->paterno}} {{$item->perfil->materno}}</option>
                                
                                @endif
                            @endforeach
                            </select>
                            <span class="help-block error" id="autor_error"></span>
                        </div>
                        <div class="form-group col-xs-4" id="entrevistado_error_div">
                            <select class="form-control selectpicker" name="entrevistado" data-live-search="true">
                            
                            @foreach($entrevistado as $key=>$item)
                                @if($item->id==$datos->id_entrevistado)
                                <option value="{{$item->id}}" selected>{{$item->nombre}} {{$item->paterno}} {{$item->materno}}</option>
                                @else
                                <option value="{{$item->id}}">{{$item->nombre}} {{$item->paterno}} {{$item->materno}}</option>
                                @endif
                            @endforeach
                            </select>
                            <span class="help-block error" id="entrevistado_error"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            <label>Ingresa la descripcion de la nota</label>
                        </div>
                    </div>
                    <div class="row">
                        
                        <div class="form-group col-xs-12" id="descripcion_error_div">
                            <textarea id="descripcion" name="descripcion" rows="10" cols="80">   
                            {{$datos->descripcion}}             
                            </textarea>
                            <span class="help-block error" id="descripcion_error"></span>
                        </div>
                    </div>
                    
                    


                    <div class="box-footer">
                        
                            <button type="submit" class="btn btn-primary pull-right">Guardar</button>
                        
                    </div>
                
                </div>
                {!! Form::close() !!}
                <!-- /.box-body -->
            
            </div>
        </div>
    </div>
</section>

<script>
    $(function () {
        // Replace the <textarea id="editor1"> with a CKEditor
        // instance, using default configuration.
        CKEDITOR.replace('descripcion')
        //bootstrap WYSIHTML5 - text editor
        $('.textarea').wysihtml5()
    });
/*$(document).ready( function () {
    alert("asdasd");*/
    $(".mayuscula").on("keyup", function () {
        this.value=this.value.toUpperCase();
    });
    /*$("textarea").on("keyup", function () {
        this.value=this.value.toUpperCase();
    })*/
//})
    $(document).ready(function () {
        $('.selectpicker').selectpicker({
        style: 'btn-default'
        });
    });
</script>