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
                <audio src="..{{$item->ruta}}{{$item->nombre}}" controls>
                    <p>Tu navegador no implementa el elemento audio.</p>
                </audio>
                @permission('DESCARGAR')
                <a href="..{{$item->ruta}}{{$item->nombre}}" title="Descargar" download="{{$item->nombre}}"><i class="fa fa-download"></i></a>
                @endpermission
            </td>
            <td class="text-center">
                <!--<a class="btn btn-primary btn-update cargar_href" href="{{ route($path_controller.'.edit',$item->id) }}"><i class="fa fa-edit"></i></a>-->
                {!! Form::open(['method' => 'DELETE','route' => ['archivo.destroy', $item->id.'-'.$id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                    <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Eliminar"><i class="fa fa-remove"></i></button>
                {!! Form::close() !!}
           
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
<script>
$(function () {
    $('#example1').DataTable()

  })
</script>