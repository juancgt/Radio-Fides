<?php

namespace App\Http\Controllers;
use App\Nota;
use App\Entrevistado;
use App\Archivo;
use App\Categoria;
use App\User;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    var $path_view          ="admin.nota";
    var $path_controller    ="nota";
    var $title              ="Nota";
    public function index()
    {
        $datos=Nota::where('id_usuario',\Auth::id())->orderBy('id','desc')->get();
        //return $datos;
        return view($this->path_view.'.index')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
            ->with('title',$this->title);
    }
   
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $autor=User::where('estado','A')->get();
        $entrevistado=Entrevistado::where('estado','A')->get();
        //return $entrevistado;
        $categoria=Categoria::where('estado','A')->get();
        return view($this->path_view.'.create')
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('autor',$autor)
            ->with('entrevistado',$entrevistado)
            ->with('categoria',$categoria);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //return $request->all();
        $this->validate($request,[
            'titulo' => 'required',
            'categoria' => 'required|numeric',
            'autor' => 'required|numeric',
            'entrevistado' => 'required|numeric',
            'descripcion' => 'required',
            'lugar' => 'required',
            'fecha_entrevista' => 'required|date'
        ],
        ['required'   => 'El campo :attribute es obligatorio.',
        'different'  => 'El campo ubicacion y traslado deben ser diferente.',
        'date'       => 'La fecha es invalida',
        'numeric'       => 'El campo :attribute debe contener datos numericos.',
        'unique'       => 'El :attribute ya existe.',
        'alpha_dash' => ' El campo :attribute solo puede contener caracteres alfanuméricos, así como guiones altos y bajos.',
        'max' => 'El :attribute no debe ser mayor a :max caracteres.',
        'alpha'=> 'El :attribute debe contener únicamente caracteres alfabéticos.',
        'regex' => 'El :attribute contiene caracteres que no corresponden a un :attribute.',
        'min' => 'El :attribute debe tener al menos :min caracteres.']
        );

        $id_usuario = \Auth::id();
        $nota=new Nota();
        $nota->titulo=$request->titulo;
        $nota->descripcion=$request->descripcion;
        $nota->id_categoria=$request->categoria;
        $nota->id_usuario=$request->autor;
        $nota->lugar=$request->lugar;
        $nota->id_entrevistado=$request->entrevistado;
        $nota->fecha_entrevista=$request->fecha_entrevista;
        $nota->save();
        return url($this->path_controller);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //return $id;
        $datos=Archivo::where('id_nota',$id)->get();
        //return $datos;
        return view($this->path_view.'.show')
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$datos)
            ->with('id',$id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $datos=Nota::find($id);
        $autor=User::where('estado','A')->get();
        $entrevistado=Entrevistado::where('estado','A')->get();
        //return $entrevistado;
        $categoria=Categoria::where('estado','A')->get();
        //return $categoria;
        return view($this->path_view.'.edit')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
            ->with('autor',$autor)
            ->with('entrevistado',$entrevistado)
            ->with('categoria',$categoria)
            ->with('title',$this->title)
            ->with('id',$id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request,[
            'titulo' => 'required',
            'categoria' => 'required|numeric',
            'autor' => 'required|numeric',
            'entrevistado' => 'required|numeric',
            'descripcion' => 'required',
            'lugar' => 'required',
            'fecha_entrevista' => 'required|date'
        ],
        ['required'   => 'El campo :attribute es obligatorio.',
        'different'  => 'El campo ubicacion y traslado deben ser diferente.',
        'date'       => 'La fecha es invalida',
        'numeric'       => 'El campo :attribute debe contener datos numericos.',
        'unique'       => 'El :attribute ya existe.',
        'alpha_dash' => ' El campo :attribute solo puede contener caracteres alfanuméricos, así como guiones altos y bajos.',
        'max' => 'El :attribute no debe ser mayor a :max caracteres.',
        'alpha'=> 'El :attribute debe contener únicamente caracteres alfabéticos.',
        'regex' => 'El :attribute contiene caracteres que no corresponden a un :attribute.',
        'min' => 'El :attribute debe tener al menos :min caracteres.']
        );
        
        $id_usuario = \Auth::id();
        $nota=Nota::find($id);
        $nota->titulo=$request->titulo;
        $nota->descripcion=$request->descripcion;
        $nota->id_categoria=$request->categoria;
        $nota->id_usuario=$request->autor;
        $nota->lugar=$request->lugar;
        $nota->id_entrevistado=$request->entrevistado;
        $nota->fecha_entrevista=$request->fecha_entrevista;
        $nota->update();

        return url($this->path_controller);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //return "asdasdsad";
        $nota=Nota::find($id);
        $nota->delete();
        /*if($categoria->estado=='A')
            $categoria->estado='X';
        else
            $categoria->estado='A';        
        $categoria->update();*/
        return url($this->path_controller);
    }
}