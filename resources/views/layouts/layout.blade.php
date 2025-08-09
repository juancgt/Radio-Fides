<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Radio Fides</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="../css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="../css/_all-skins.min.css">
  <!-- Morris chart -->
  <!--<link rel="stylesheet" href="../css/morris.css">-->
  <!-- jvectormap -->
  <link rel="stylesheet" href="../css//jquery-jvectormap.css">
  <!-- Date Picker -->
  <link rel="stylesheet" href="../css/bootstrap-datepicker.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../css/daterangepicker.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="../css/bootstrap3-wysihtml5.min.css">

  <!--para las alertas al crear editar registros-->
  <link rel="stylesheet" href="../css/sweetalert2.min.css">


  <!-- Latest compiled and minified CSS -->
  <link rel="stylesheet" href="../css/bootstrap-select.min.css">
  <!-- Latest compiled and minified CSS -->
  <link rel="stylesheet" href="../css/dataTables.bootstrap.min.css">
  <!--file input-->
  <link href="../css/fileinput.min.css" media="all" rel="stylesheet" type="text/css" />

	
<!-- Latest compiled and minified JavaScript -->



  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <!--<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">-->
</head>
<body class="hold-transition skin-blue sidebar-mini" id="bodyMenu">

@yield('content')
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="../js/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="../js/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<!--<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>-->
<!-- Bootstrap 3.3.7 -->
<script src="../js/bootstrap.min.js"></script>
<!-- Morris.js charts -->
<script src="../js/raphael.min.js"></script>
<!--<script src="../js/morris.min.js"></script>-->
<!-- Sparkline -->
<script src="../js/jquery.sparkline.min.js"></script>
<!-- jvectormap -->
<script src="../js/jquery-jvectormap-1.2.2.min.js"></script>
<script src="../js/jquery-jvectormap-world-mill-en.js"></script>
<!-- jQuery Knob Chart -->
<script src="../js/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="../js/moment.min.js"></script>
<script src="../js/daterangepicker.js"></script>
<!-- datepicker -->
<script src="../js/bootstrap-datepicker.min.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="../js/bootstrap3-wysihtml5.all.min.js"></script>
<!-- Slimscroll -->
<script src="../js/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="../js/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="../js/adminlte.min.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<!--<script src="../js/dashboard.js"></script>-->
<!-- AdminLTE for demo purposes -->
<script src="../js/demo.js"></script>

<!--para las alertas al crear editar registros-->
<script src="../js/sweetalert2.min.js"></script>

<script src="../js/bootstrap-select.min.js"></script>

<script src="../js/jquery.dataTables.min.js"></script>
<script src="../js/dataTables.bootstrap.min.js"></script>

<!--para el editor-->
<script src="../js/ckeditor.js"></script>

<!--file input-->
<script src="../js/fileinput.min.js" type="text/javascript"></script>
<script src="../js/es.js" type="text/javascript"></script>	

<script>
$(function(){
    
    


    $(document).on("click",".cargar_href",function() {
        
        var ruta=$(this).attr("href");
        //alert(ruta);
        url = ruta;
        $("#content_prc").load(ruta);
        //$( "#content_prc" ).height( 10000 )
        
        var r = verificarSesion(ruta)
        ///////variables globales a default ///////////
        var items = [];
        var persona;
        var exist = false;
        var index;
        var total = 0;
        ///////////////////////////////////////////////
        /*if($( "#bodyMenu" ).hasClass( "control-sidebar-open" )){
            $( "#bodyMenu" ).removeClass( "control-sidebar-open" )
        }*/
        return false;
    });

    function verificarSesion(ruta){
        $.ajax({
            url: ruta,
            statusCode: {
            401: function() {
                swal(
                    'Error!',
                    'Su Session Termino actualice la pagina',
                    'error'
                )
                setTimeout(
                    function() {
                        location.reload(true);
                    }, 2500);
            }
            },
            success: function () {
                //console.log("sesion valida")
            }
        });
    }
});

/*$(document).on("submit",".enviarFormTablaPago",function(e) {
    //var formulario = new FormData();    
    //formulario.append( 'file', input.files[0] );
   // /alert("adasd");
    //return false;
    
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            //return false;
            $('.enviarFormTablaPago').trigger("reset");
            $('.datosTrTabla').remove();
                //$('#tablaDatos').append('asdasdasd');
            for(var i=0; i < data.length; i++){
                if(i==0)
                    $('.odd').remove();
                //$('#tablaDatos tr:last').after("as");
                $('#tablaDatos').append('<tr class="datosTrTabla">'+
                                                    '<td>'+ data[i]['monto']+'</td>'+
                                                    '<td>'+ data[i]['fecha_creacion'] +'</td>'+
                                                    '<td>'+ 
                                                    (data[i]['estado']=='A' ? 
                                                    '<span class="label label-primary">Activo</span>'
                                                    :
                                                    '<span class="label label-danger">Inactivo</span>'+
                                                    '</td>'
                                                    )+
                                                    '<td class="text-center">'+
                                                    '<a class="btn btn-primary btn-update cargar_href"><i class="fa fa-edit"></i></a>'+
                                                    '<a class="btn btn-danger btn-delete"><i class="fa fa-remove"></i></a>'+
                                                    '<a class="btn btn-info cargar_href"><i class="fa fa-eye"></i></a>'+
                                                    '</td>'+
                                                '</tr>');
            }
                //$('.odd').remove();
 
        },
        error: function(data){
             swal(
                'Error!',
                'Hubo un problema al guardar el Formulario',
                'error'
             )
            //Errores
        }
    })
});*/
/*$(document).on("submit",".enviarFormTablaSesion",function(e) {
    //var formulario = new FormData();    
    //formulario.append( 'file', input.files[0] );
   // /alert("adasd");
    //return false;
    
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            //return false;
            $('.enviarFormTablaSesion').trigger("reset");
            $('.datosTrTabla').remove();
                //$('#tablaDatos').append('asdasdasd');
            for(var i=0; i < data.length; i++){
                if(i==0)
                    $('.odd').remove();
                //$('#tablaDatos tr:last').after("as");
                $('#tablaDatos').append('<tr class="datosTrTabla">'+
                                                    '<td>'+ data[i]['nombre']+' '+data[i]['paterno']+' '+data[i]['materno']+' - '+data[i]['ci']+'</td>'+
                                                    '<td>'+ data[i]['forma_pago'] +'</td>'+
                                                    '<td>'+ data[i]['tiempo']+' Días '+data[i]['costo']+'Bs.'+'</td>'+
                                                    '<td>'+ data[i]['saldo'] +'</td>'+
                                                    '<td>'+ 
                                                    (data[i]['estado']=='A' ? 
                                                    '<span class="label label-primary">Activo</span>'
                                                    :
                                                    '<span class="label label-danger">Inactivo</span>'+
                                                    '</td>'
                                                    )+
                                                    '<td class="text-center">'+
                                                    '<a class="btn btn-primary btn-update cargar_href"><i class="fa fa-edit"></i></a>'+
                                                    '<a class="btn btn-danger btn-delete"><i class="fa fa-remove"></i></a>'+
                                                    '<a class="btn btn-info cargar_href"><i class="fa fa-eye"></i></a>'+
                                                    '</td>'+
                                                '</tr>');
            }
                //$('.odd').remove();
 
        },
        error: function(data){
             swal(
                'Error!',
                'Hubo un problema al guardar el Formulario',
                'error'
             )
            //Errores
        }
    })
});*/
$(document).on("submit",".enviarFormTabla",function(e) {
    //var formulario = new FormData();    
    //formulario.append( 'file', input.files[0] );
   // /alert("adasd");
    //return false;
    
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            $("#content_nota").empty();
            $("#content_nota").append(data); 
        },
        error: function(data){
            $('.form-group').removeClass("has-error").addClass("");

            $(".error").empty();
            for(key in data.responseJSON)
            {
                $("#"+key+"_error_div").addClass('has-error');
                $("#"+key+"_error").append(data.responseJSON[key]);
            }
            //Errores
        }
    })
});
//destroyForm
$(document).on("submit",".destroyForm",function(e) {

    var mensaje;
    var opcion = confirm("Desea realizar la accion ?");
    if(opcion == true)
    {
             
        $.ajaxSetup({
            header:$('meta[name="_token"]').attr('content')
        })
        e.preventDefault(e);
        $.ajax({
            type:"POST",
            url:$(this).attr('action'),
            data: new FormData(this),
            processData: false,
            contentType: false,
            cache: false,
            success: function(data){
                console.log(data);
                swal(
                    'Exito!',
                    'Se realizo de forma correcta!',
                    'success'
                )
                $('.enviarForm').trigger("reset");
                //$("#content_prc").load(url);
                $("#content_prc").load(data);
            },
            error: function(data){
                swal(
                    'Error!',
                    'Hubo un problema',
                    'error'
                )
            }
        })
    }
    
    return false;
});
$(document).on("submit",".enviarForm",function(e) {

    
    
    $.ajaxSetup({
        header:$('meta[name="_token"]').attr('content')
    })
    e.preventDefault(e);
    $.ajax({
        type:"POST",
        url:$(this).attr('action'),
        data: new FormData(this),
        processData: false,
        contentType: false,
        cache: false,
        success: function(data){
            console.log(data);
            swal(
                'Exito!',
                'Formulario fue guardado Correctamente!',
                'success'
            )
            $('.enviarForm').trigger("reset");
            
            $("#content_prc").load(data);
        },
        error: function(data){

            //console.log(data.responseJSON);
            //var keys=Object.keys(data.responseJSON);
            //console.log(keys);

            $('.form-group').removeClass("has-error").addClass("");

            $(".error").empty();
            for(key in data.responseJSON)
            {
                $("#"+key+"_error_div").addClass('has-error');
                $("#"+key+"_error").append(data.responseJSON[key]);
            }

        }
    })
    return false;
});



  $(function () {
    $('#example1').DataTable();

  })

</script>
</body>
</html>
