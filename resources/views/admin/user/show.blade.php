<link rel="stylesheet" href="../css/dataTables.bootstrap.min.css">

    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        {{$title}}
        <small>vista previa</small>
      </h1>
      <ol class="breadcrumb">
      <li><a href="{{ route($path_controller.'.index') }}" class="cargar_href"><i class="fa fa-user-plus"></i> Inicio</a></li>
        <li class="active">Ver</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->

          <div class="box box-primary">
            <div class="box-header">
              <h3 class="box-title">Ver Datos</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body no-padding">
              <table class="table table-condensed">
                <tr>
                  <td rowspan="11" width="20%">
                  @if($perfil->foto!=null)
                  <img src="data:image/jpeg;base64,{{$perfil->foto}}" alt="Imagen de Usuario" width="100%">
                  @else
                  <img src="../img/incognito.jpg" alt="Imagen de Usuario" width="100%">
                  @endif
                  </td>
                  <th>Usuario: </th>
                  <td>{{$datos->name}}</td>
                </tr>
                <tr>
                  <th>Correo: </th>
                  <td>{{$datos->email}}</td>
                </tr>
                
                <?php $bol=true;?>
                @foreach($rol as $key=>$item)
                <tr>
                  @if($bol)
                  <th>Rol: </th>
                  <?php $bol=false;?>
                  @endif
                  <td>{{$item->name}}</td>
                </tr>
                @endforeach
                <tr>
                  <th>Nombres: </th>
                  <td>{{$perfil->nombre}}</td>
                </tr>
                <tr>
                  <th>Apellido Paterno: </th>
                  <td>{{$perfil->paterno}}</td>
                </tr>
                <tr>
                  <th>Apellido Materno: </th>
                  <td>{{$perfil->materno}}</td>
                </tr>
                <tr>
                  <th>C.I.: </th>
                  <td>{{$perfil->ci}}</td>
                </tr>
                <tr>
                  <th>Direccion: </th>
                  <td>{{$perfil->direccion}}</td>
                </tr>
                <tr>
                  
                  <th>Telefono: </th>
                  <td>{{$perfil->telefono}}</td>
                </tr>
                <tr>
                  <th>Estado: </th>
                  <td>
                    ACTIVO
                  </td>
                </tr>
                <tr>
                  <th>Fecha de Creacion: </th>
                  <td>{{$datos->created_at}}</td>
                </tr>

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

<script src="../js/jquery.dataTables.min.js"></script>
<script src="../js/dataTables.bootstrap.min.js"></script>
<script>
  $(function () {
    $('#example1').DataTable()

  })
</script>
