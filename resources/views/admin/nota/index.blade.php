<link rel="stylesheet" href="../css/dataTables.bootstrap.min.css">

    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
        <li><i class="fa  fa-newspaper-o"></i class="active"> Inicio</li>
        <!--<li><a href="#">Tables</a></li>
        <li class="active">Data tables</li>-->
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Lista</h3>
              <div class="pull-right">
                <a class="btn btn-sm btn-success cargar_href" href="{{ route($path_controller.'.create') }}" role="button">
                <i class="fa fa-plus">
                </i>
                Nuevo
                </a>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>Codigo</th>
                    <th>Lugar y Fecha</th>
                    <th>Categoria</th>
                    <th>Autor</th>
                    <th>Entrevistado</th>
                    <th>Descripcion</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($datos as $key=>$item)
                    <tr>
                        <td>{{$item->id}}</td>
                        <td>{{$item->fecha_entrevista}} - {{$item->lugar}}</td>
                        <td>{{$item->categoria->nombre}}</td>
                        <td>{{$item->usuario->perfil->nombre}} {{$item->usuario->perfil->paterno}} {{$item->usuario->perfil->materno}}</td>
                        <td>{{$item->entrevistado->nombre}} {{$item->entrevistado->paterno}} {{$item->entrevistado->materno}}</td>
                        <td><p><b>{{$item->titulo}}</b></p></td>

                        <td class="text-center">
                            <a class="btn btn-primary btn-update cargar_href" href="{{ route($path_controller.'.edit',$item->id) }}"><i class="fa fa-edit"></i></a>
                            @permission('ELIMINAR_NOTA')
                            @if($item->estado==='A')
                            {!! Form::open(['method' => 'DELETE','route' => [$path_controller.'.destroy', $item->id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                                <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Eliminar"><i class="fa fa-remove"></i></button>
                            {!! Form::close() !!}
                            @else
                            {!! Form::open(['method' => 'DELETE','route' => [$path_controller.'.destroy', $item->id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                                <button class="btn btn-success " data-toggle="tooltip" data-placement="bottom" title="Habilitar"><i class="fa fa-check"></i></button>
                            {!! Form::close() !!}
                            @endif
                            @endpermission
                            <a class="btn btn-info cargar_href" href="{{ route($path_controller.'.show',$item->id) }}" title="Cargar Archivo"><i class="fa fa-file-sound-o"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <th>Codigo</th>
                    <th>Lugar y Fecha</th>
                    <th>Categoria</th>
                    <th>Autor</th>
                    <th>Entrevistado</th>
                    <th>Descripcion</th>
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
</script>
