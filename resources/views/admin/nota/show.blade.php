
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
      <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa fa-dashboard"></i> Inicio</a></li>
      <li class="active">Ver</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        



    <div class="row">
        
        <div class="col-xs-12">
          <!-- /.box -->

            <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Registro de grabaciones</h3>
            </div>
            <div class="box-body">
                {!! Form::open(['route' => 'archivo.store','method' => 'POST','class'=>'enviarFormTabla','enctype'=>'multipart/form-data']) !!}
                <DIV class="panel-body">
                    
                        <input type="hidden" id="_id" name="id" value="{{$id}}">
                        <input type="hidden" id="csrf_token" name="_token" value="{{ csrf_token() }}">
                        <label for="audio" role="button">Seleccionar Archivos</label>
                        <input id="audio" name="audio[]" type="file" multiple>
                        <!--<SMALL class="form-text text-muted">Seleccionar archivos de Office 201X: docx, xlsx, pptx y pdf hasta un máximo de 5.</SMALL>-->
                        <SMALL class="form-text text-muted">Seleccionar archivos en formato Mp3 hasta un máximo de 5.</SMALL>
                        
                    
                    <p>&nbsp;</p>
                    <div class="alert alert-success" role="alert"></div>
                </DIV>
                {!! Form::close() !!}
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>





      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Lista</h3>
              <div class="pull-right">
                {{--<a class="btn btn-sm btn-success cargar_href" href="{{ route($path_controller.'.create') }}" role="button">
                <i class="fa fa-plus">
                </i>
                Nuevo
                </a>--}}
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body" id="content_show">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Grabacion</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody id="tablaDatos">
                    
                    @foreach($datos as $key=>$item)
                    <tr class="datosTrTabla">
                         <td>
                            {{$item->nombre}}
                        </td>
                        <td>
                            {{--<audio src="..{{$item->ruta}}{{$item->nombre}}" download="asdsad" controls>
                                <p>Tu navegador no implementa el elemento audio.</p>
                            </audio>--}}
                            <audio src="data:audio/mp3;base64,{{$item->archivo}}" controls></audio>
                            @permission('DESCARGAR')
                            <a href="..{{$item->ruta}}{{$item->nombre}}" title="Descargar" download="{{$item->nombre}}"><i class="fa fa-download"></i></a>
                            @endpermission
                        </td>
                        <td class="text-center">
                            <!--<a class="btn btn-primary btn-update cargar_href" href="{{ route($path_controller.'.edit',$item->id) }}"><i class="fa fa-edit"></i></a>-->
                            @permission('ELIMINAR_NOTA')
                            {!! Form::open(['method' => 'DELETE','route' => ['archivo.destroy', $item->id.'-'.$id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                                <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Eliminar"><i class="fa fa-remove"></i></button>
                            {!! Form::close() !!}
                            @endpermission
                            <!--<a class="btn btn-info cargar_href" href="{{ route($path_controller.'.show',$item->id) }}"><i class="fa fa-eye"></i></a>-->
                        </td>
                    </tr>
                    @endforeach

                </tbody>
                <tfoot>
                <tr>
                    <th>Nombre</th>
                    <th>Grabacion</th>
                    <th>Acciones</th>
                </tr>
                </tfoot>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->

<!-- DataTables -->

<script>
  $(function () {
    $('#example1').DataTable()

  })
  $(document).ready(function () {
    $('.selectpicker').selectpicker({
    style: 'btn-default'
    });
});



/*fle input */
// Tipos de archivos admitidos por su extensión
//var tipos = ['docx','xlsx','pptx','pdf','mp3'];
var tipos = ['jpg','png'];
// Contadores de archivos subidos por tipo
	//var contadores=[0,0,0,0];
    var contadores=[0];
// Reinicia los contadores de tipos subidos
	var reset_contadores = function() {
		for(var i=0; i<tipos.length;i++) {
				contadores[i]=0;
		}
	};
// Incrementa el contador de tipo según la extensión del archivo subido	
	var contadores_tipos = function(archivo) {
		for(var i=0; i<tipos.length;i++) {
			if(archivo.indexOf(tipos[i])!=-1) {
				contadores[i]+=1;
				break;	
			}
		}
	};
// Inicializamos el plugin fileinput:
//		traducción al español
//		script para procesar las peticiones de subida
//		desactivar la subida asíncrona
//		máximo de ficheros que se pueden seleccionar	
//		Tamaño máximo en Kb de los ficheros que se pueden seleccionar
//		no mostrar los errores de tipo de archivo (cuando el usuario selecciona un archivo no permitido)
//		tipos de archivos permitidos por su extensión (array definido al principio del script)
    $('#audio').fileinput({
        language: 'es',
        uploadUrl: '/archivo',
		uploadAsync: false,
        uploadExtraData:{'_token':$('#csrf_token').val(),'id':$('#_id').val()},
		maxFileCount: 5,
		maxFileSize: 999999999,
		removeFromPreviewOnError: true,
        allowedFileExtensions : tipos
    });
// Evento filecleared del plugin que se ejecuta cuando pulsamos el botón 'Quitar'
//		Vaciamos y ocultamos el div de alerta
	$('#audio').on('filecleared', function(event) {
		$('div.alert').empty();
		$('div.alert').hide();		
	});
// Evento filebatchuploadsuccess del plugin que se ejecuta cuando se han enviado todos los archivos al servidor
//		Mostramos un resumen del proceso realizado
//			Carpeta donde se han almacenado y total de archivos movidos
//			Nombre y tamaño de cada archivo procesado
//			Totales de archivos por tipo
	$('#audio').on('filebatchuploadsuccess', function(event, data, previewId, index) {
	var ficheros = data.files;
	var respuesta = data.response;
	var total = data.filescount;
	var mensaje;
	var archivo;
	var total_tipos='';
	
		reset_contadores(); // Resetamos los contadores de tipo de archivo
		// Comenzamos a crear el mensaje que se mostrará en el DIV de alerta
        console.log(data);
		mensaje='<p>'+total+ ' ficheros almacenados en la carpeta: '+respuesta.dirupload+'<br><br>';
		mensaje+='Ficheros procesados:</p><ul>';
		// Procesamos la lista de ficheros para crear las líneas con sus nombres y tamaños
		for(var i=0;i<ficheros.length;i++) {
			if(ficheros[i]!=undefined) {
				archivo=ficheros[i];				
				tam=archivo.size / 1024;
				mensaje+='<li>'+archivo.name+' ('+Math.ceil(tam)+'Kb)'+'</li>';
				contadores_tipos(archivo.name);
			} 
		};
		
		mensaje+='</ul><br/>';
		// Línea que muestra el total de ficheros por tipo que se han subido
		for(var i=0; i<contadores.length; i++)  total_tipos+='('+contadores[i]+') '+tipos[i]+', ';
		// Apaño para eliminar la coma y el espacio (, ) que se queda en el último procesado
		total_tipos=total_tipos.substr(0,total_tipos.length-2);
		mensaje+='<p>'+total_tipos+'</p>';
		// Si el total de archivos indicados por el plugin coincide con el total que hemos recibido en la respuesta del script PHP
		// mostramos mensaje de proceso correcto
		if(respuesta.total==total) mensaje+='<p>Coinciden con el total de archivos procesados en el servidor.</p>';
		else mensaje+='<p>No coinciden los archivos enviados con el total de archivos procesados en el servidor.</p>';
		// Una vez creado todo el mensaje lo cargamos en el DIV de alerta y lo mostramos
		$('div.alert').html(mensaje);
		$('div.alert').show();
        

        var ruta="http://localhost:8000/archivo/{{$id}}";
        $("#content_show").load(ruta);
    });
// Ocultamos el div de alerta donde se muestra un resumen del proceso
	$('div.alert').hide();
	/*end file input */
</script>
