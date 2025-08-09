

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
              <h3 class="box-title">Asignacion de Permisos</h3>
            </div>
            <div class="box-body">
                {!! Form::open(['route' => 'permission.store','method' => 'POST','class'=>'enviarForm','enctype'=>'multipart/form-data']) !!}
                <div class="row">
                    <div class="col-xs-4 col-md-offset-2">
                        <label>Rol</label>
                    </div>
                    <div class="col-xs-4">
                        <label>Permiso</label>
                    </div>                 
                </div>
              
                <div class="row">
                    <input type="hidden" value="{{$id}}" name="id_rol">
                    <div class="form-group col-xs-4 col-md-offset-2" id="rol_error_div">
                        <input type="text" class="form-control" placeholder="Introduzca ..." name="rol" value="{{$rol->name}}" disabled>
                        <span class="help-block error" id="rol_error"></span>
                    </div>
                    <div class="form-group col-xs-4" id="permiso_error_div">
                        <select class="form-control selectpicker" name="permiso" data-live-search="true">
                        <option value="">Seleccione</option>
                        @foreach($permiso as $key=>$item)
                            <option value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach
                        </select>
                        <span class="help-block error" id="permiso_error"></span>
                    </div>    
                </div>
                
                <div class="row">
                    <div class="col-xs-12">
                        <div class="pull-right">
                            
                            <input type="submit" class="btn btn-block btn-primary" value="Insertar" >
                        </div>
                    </div>
                </div>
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
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                      <th>Name</th>
                      <th>Descripcion</th>
                      <th>Estado</th>
                      <th>Acciones</th>
                  </tr>
                </thead>
                <tbody id="tablaDatos">
                    
                    @foreach($datos as $key=>$item)
                    <tr class="datosTrTabla">
                        <td>{{$item->name}}</td>
                        <td>{{$item->description}}</td>
                        <td>
                            <span class="label label-primary">Activo</span>
                        </td>
                        <td class="text-center">
                            <!--<a class="btn btn-primary btn-update cargar_href" href="{{ route('permission.edit',$item->id.'-'.$id) }}"><i class="fa fa-edit"></i></a>-->
                            {!! Form::open(['method' => 'DELETE','route' => ['permission.destroy', $item->id.'-'.$id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                                <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Eliminar"><i class="fa fa-remove"></i></button>
                            {!! Form::close() !!}
                            <!--<a class="btn btn-info cargar_href" href="{{ route('permission.show',$item->id) }}"><i class="fa fa-eye"></i></a>-->
                        </td>
                    </tr>
                    @endforeach

                </tbody>
                <tfoot>
                  <tr>
                      <th>Nombre</th>
                      <th>Descripcion</th>
                      <th>Estado</th>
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
</script>
