<?php

namespace App\Http\Controllers;
use App\User;
use App\Nota;
use App\Categoria;
use App\Entrevistado;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    var $path_view          ="admin.user";
    var $path_controller    ="user";
    var $title              ="Principal";
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $id_user=\Auth::user()->id;
        $user=User::find($id_user);
        $perfil=$user->perfil;
        $datos=Nota::orderBy('id','desc')->get();
        $autor=User::all();
        $categoria=Categoria::all();
        $entrevistado=Entrevistado::all();
        //return $datos[2]->usuario;
        return view('home')->with('path_controller',$this->path_controller)
            ->with('autor',$autor)
            ->with('categoria',$categoria)
            ->with('entrevistado',$entrevistado)
            ->with('datos',$datos)
            ->with('title',$this->title)
            ->with('perfil',$perfil);
    }

    public function store(Request $request)
    {
        $datos=Nota::where('id_categoria','like','%'.$request->categoria.'%')
            ->where('id_usuario','like','%'.$request->autor.'%')
            ->where('id_entrevistado','like','%'.$request->entrevistado.'%')
            ->where('fecha_entrevista','like','%'.$request->fecha.'%')->get();
        //return $datos;
        //$datos=Nota::where('id_categoria',$request->categoria);
        //$query="select * from nota ";
        
            //$query=$query."where id_categoria='$request->categoria'";

        //$datos=\DB::select(\DB::raw($query));
        //return $datos;
        return view('admin.home.index')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
            ->with('title',$this->title);
    }
}
