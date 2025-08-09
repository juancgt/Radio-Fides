<section class="content">
<div class="row">

  <div class="col-xs-12">
            <!-- /.box -->

    <div class="box">
      <div class="box-header">
        <h3 class="box-title">Lista</h3>
        
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="example1" class="table table-bordered table-striped">
          <thead>
          <tr>
              <!--<th>Codigo</th>
              <th>Lugar y Fecha</th>
              <th>Categoria</th>
              <th>Autor</th>
              <th>Entrevistado</th>-->
              <th>Notas</th>
              
          </tr>
          </thead>
          <tbody>
              @foreach($datos as $key=>$item)
              <tr>

                  <td><h3><p ALIGN="justify"><b>{{$item->titulo}}</b></p></h3>
                      <p ALIGN="justify"><?php print($item->descripcion) ?></p>
                      @foreach($item->archivo as $archivo)
                            <p>
                            <audio src="..{{$archivo->ruta}}{{$archivo->nombre}}" controls>
                                
                            </audio>
                            @permission('DESCARGAR')
                            <a href="..{{$archivo->ruta}}{{$archivo->nombre}}" title="Descargar" download="{{$archivo->nombre}}"><i class="fa fa-download"></i></a>
                            @endpermission
                            </p>
                            @endforeach
                      <hr>
                      <div class="alert alert-success alert-dismissible">
                      <p>CATEGORIA: {{$item->categoria->nombre}}</p>
                      <p>AUTOR: {{$item->usuario->perfil->nombre}} {{$item->usuario->perfil->paterno}} {{$item->usuario->perfil->materno}}</p>
                      <p>ENTREVISTADO: {{$item->entrevistado->nombre}} {{$item->entrevistado->paterno}} {{$item->entrevistado->materno}}</p>
                      <p ALIGN="right" style="";><span>{{$item->lugar}} - {{$item->fecha_entrevista}}</span></p>
                      </div>
                  </td>

                  {{--<td class="text-center">
                      <a class="btn btn-primary btn-update cargar_href" href="{{ route($path_controller.'.edit',$item->id) }}"><i class="fa fa-edit"></i></a>
                      @if($item->estado==='A')
                      {!! Form::open(['method' => 'DELETE','route' => [$path_controller.'.destroy', $item->id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                          <button class="btn btn-danger btn-delete" data-toggle="tooltip" data-placement="bottom" title="Eliminar"><i class="fa fa-remove"></i></button>
                      {!! Form::close() !!}
                      @else
                      {!! Form::open(['method' => 'DELETE','route' => [$path_controller.'.destroy', $item->id],'style'=>'display:inline','class'=>'destroyForm']) !!}
                          <button class="btn btn-success " data-toggle="tooltip" data-placement="bottom" title="Habilitar"><i class="fa fa-check"></i></button>
                      {!! Form::close() !!}
                      @endif
                      <a class="btn btn-info cargar_href" href="{{ route($path_controller.'.show',$item->id) }}" title="Ver"><i class="fa fa-eye"></i></a>
                  </td>--}}
              </tr>
              @endforeach
          </tbody>
          <tfoot>
          <tr>
              <!--<th>Codigo</th>
              <th>Lugar y Fecha</th>
              <th>Categoria</th>
              <th>Autor</th>
              <th>Entrevistado</th>-->
              <th>Notas</th>
              
          </tr>
          </tfoot>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
</section>

