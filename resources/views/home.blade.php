@extends('layouts.layout')

@section('content')
{{--<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">Dashboard</div>

                <div class="panel-body">
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    You are logged in!
                </div>
            </div>
        </div>
    </div>
</div>--}}


<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="index2.html" class="logo">
      <img src="../img/radio_fides.png" alt="" width="100px">
    
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!-- Messages: style can be found in dropdown.less-->
          

          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              @if($perfil->foto!=NULL)
                <img src="data:image/jpeg;base64,{{$perfil->foto}}" class="user-image" alt="User Image">
              @else
                <img src="../img/incognito.jpg" class="user-image" alt="User Image">
              @endif
              <span class="hidden-xs">{{ Auth::user()->name }}</span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                @if($perfil->foto!=NULL)
                  <img src="data:image/jpeg;base64,{{$perfil->foto}}" class="img-circle" alt="User Image">
                @else
                  <img src="../img/incognito.jpg" class="img-circle" alt="User Image">
                @endif

                <p>
                  Usuario - {{ Auth::user()->name }}
                  <small>{{$perfil->nombre}} {{$perfil->paterno}} {{$perfil->materno}}</small>
                </p>
              </li>
              <!-- Menu Body -->
              <li class="user-body">
                <div class="row">
                  <div class="col-xs-4 text-center">
                    <a href="#">Followers</a>
                  </div>
                  <div class="col-xs-4 text-center">
                    <a href="#">Sales</a>
                  </div>
                  <div class="col-xs-4 text-center">
                    <a href="#">Friends</a>
                  </div>
                </div>
                <!-- /.row -->
              </li>
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="#" class="btn btn-default btn-flat">Profile</a>
                </div>
                <div class="pull-right">
                {{--<a href="#" class="btn btn-default btn-flat">Sign out</a>--}}

                    <a class="btn btn-default btn-flat" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                document.getElementById('logout-form').submit();">
                        Cerrar Sesion
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                </div>
              </li>
            </ul>
          </li>
          <!-- Control Sidebar Toggle Button -->
          
        </ul>
      </div>
    </nav>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          
          {{--@if($perfil->foto!=NULL)
            <img src="data:image/jpeg;base64,{{$perfil->foto}}" class="img-circle" alt="User Image">
          @else
            <img src="../img/incognito.jpg" class="img-circle" alt="User Image">
          @endif--}}
        </div>
        <div class="pull-left info">
          <p>{{ Auth::user()->name }}</p>
          <a href="#"><i class="fa fa-circle text-success"></i> En linea</a>
        </div>
      </div>
      <!-- search form -->
      <!--<form action="#" method="get" class="sidebar-form">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search...">
          <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
        </div>
      </form>-->
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">NAVEGACIÓN PRINCIPAL</li>

        <!--menu clase-->
        @permission('BUSCADOR')<!--AQUI VIENE EL NOMBRE DEL PERMISO QUE CREAMOS EN LA BASE DE DATOS-->
        <li>
          <a href="/home">
            <i class="fa fa-th"></i> <span>Inicio</span>
            <!--<span class="pull-right-container">
              <small class="label pull-right bg-green">new</small>
            </span>-->
          </a>
        </li>
        @endpermission
        <li class="treeview">
          <a href="#">
            <i class="fa fa-user-plus"></i> <span>Administracion</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            @permission('ROLES')
            <li><a href="{{url('/role')}}" class="cargar_href"><i class="fa fa-circle-o"></i>Roles</a></li>
            @endpermission
            @permission('USUARIO')
            <li><a href="{{url('/user')}}" class="cargar_href"><i class="fa fa-circle-o"></i>Usuario</a></li>
            @endpermission
          </ul>
        </li>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-newspaper-o"></i> <span>Noticias</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
          @permission('CATEGORIA')
          <li><a href="{{url('/categoria')}}" class="cargar_href"><i class="fa fa-circle-o"></i>Categoria</a></li>
          @endpermission
          @permission('ENTREVISTADO')
          <li><a href="{{url('/entrevistado')}}" class="cargar_href"><i class="fa fa-circle-o"></i>Entrevistado</a></li>
          @endpermission
          @permission('NOTA')
          <li><a href="{{url('/nota')}}" class="cargar_href"><i class="fa fa-circle-o"></i>Nota</a></li>     
          @endpermission       
          </ul>
        </li>
        <!--end menu clase-->
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper" id="content_prc">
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
    @permission('BUSCADOR')
    <div class="row">
        
        <div class="col-xs-12">
          <!-- /.box -->

            <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Buscar nota</h3>
            </div>
            <div class="box-body">
                {!! Form::open(['route' => 'home.store','method' => 'POST','class'=>'enviarFormTabla','enctype'=>'multipart/form-data']) !!}
                <div class="row">
                    <div class="col-xs-3">
                        <label>Fecha</label>
                    </div>
                    <div class="col-xs-3">
                        <label>Categoria</label>
                    </div>
                    <div class="col-xs-3">
                        <label>Autor</label>
                    </div>
                    <div class="col-xs-3">
                        <label>Entrevistado</label>
                    </div>
                </div>
              
                <div class="row">
                    <div class="form-group col-xs-3" id="fecha_error_div">
                        <input type="date" class="form-control" placeholder="Introduzca ..." name="fecha" value="">
                        <span class="help-block error" id="fecha_error"></span>
                    </div>
                    <div class="form-group col-xs-3" id="categoria_error_div">
                        <select class="form-control selectpicker" name="categoria" data-live-search="true">
                        <option value="">Seleccione</option>
                        @foreach($categoria as $item)
                          <option value="{{$item->id}}">{{$item->id}} - {{$item->nombre}}</option>
                        @endforeach
                        </select>
                        <span class="help-block error" id="categoria_error"></span>
                    </div>  
                    <div class="form-group col-xs-3" id="autor_error_div">
                        <select class="form-control selectpicker" name="autor" data-live-search="true">
                        <option value="">Seleccione</option>
                        @foreach($autor as $item)
                          <option value="{{$item->id}}">{{$item->item}} - {{$item->perfil->nombre}} {{$item->perfil->paterno}} {{$item->perfil->materno}}</option>
                        @endforeach
                        </select>
                        <span class="help-block error" id="autor_error"></span>
                    </div>  
                    <div class="form-group col-xs-3" id="entrevistado_error_div">
                        <select class="form-control selectpicker" name="entrevistado" data-live-search="true">
                        <option value="">Seleccione</option>
                        @foreach($entrevistado as $item)
                          <option value="{{$item->id}}">{{$item->nombre}} {{$item->paterno}} {{$item->materno}}</option>
                        @endforeach
                        </select>
                        <span class="help-block error" id="entrevistado_error"></span>
                    </div>    
                </div>
                
                <div class="row">
                    <div class="col-xs-12">
                        <div class="pull-right">
                            
                            <input type="submit" class="btn btn-block btn-primary" value="Buscar" >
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
      <div class="row" id="content_nota">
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
        <!-- /.col -->
      </div>
      @endpermission
      <!-- /.row -->
    </section>
    <!-- /.content -->
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 2.4.0
    </div>
    <strong>Copyright &copy; 2014-2016 <a href="https://adminlte.io">Almsaeed Studio</a>.</strong> All rights
    reserved.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
    <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
      <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
      <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content">
      <!-- Home tab content -->
      <div class="tab-pane" id="control-sidebar-home-tab">
        <h3 class="control-sidebar-heading">Recent Activity</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-birthday-cake bg-red"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>

                <p>Will be 23 on April 24th</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-user bg-yellow"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>

                <p>New phone +1(800)555-1234</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>

                <p>nora@example.com</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-file-code-o bg-green"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>

                <p>Execution time 5 seconds</p>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

        <h3 class="control-sidebar-heading">Tasks Progress</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Custom Template Design
                <span class="label label-danger pull-right">70%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Update Resume
                <span class="label label-success pull-right">95%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-success" style="width: 95%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Laravel Integration
                <span class="label label-warning pull-right">50%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Back End Framework
                <span class="label label-primary pull-right">68%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-primary" style="width: 68%"></div>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

      </div>
      <!-- /.tab-pane -->
      <!-- Stats tab content -->
      <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
      <!-- /.tab-pane -->
      <!-- Settings tab content -->
      <div class="tab-pane" id="control-sidebar-settings-tab">
        <form method="post">
          <h3 class="control-sidebar-heading">General Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Report panel usage
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Some information about this general settings option
            </p>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Allow mail redirect
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Other sets of options are available
            </p>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Expose author name in posts
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Allow the user to show his name in blog posts
            </p>
          </div>
          <!-- /.form-group -->

          <h3 class="control-sidebar-heading">Chat Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Show me as online
              <input type="checkbox" class="pull-right" checked>
            </label>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Turn off notifications
              <input type="checkbox" class="pull-right">
            </label>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Delete chat history
              <a href="javascript:void(0)" class="text-red pull-right"><i class="fa fa-trash-o"></i></a>
            </label>
          </div>
          <!-- /.form-group -->
        </form>
      </div>
      <!-- /.tab-pane -->
    </div>
  </aside>
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>

@endsection
