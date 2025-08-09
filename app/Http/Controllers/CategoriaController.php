<?php

namespace App\Http\Controllers;
use App\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    var $path_view          ="admin.categoria";
    var $path_controller    ="categoria";
    var $title              ="Categoria";
    public function index()
    {
        $datos=Categoria::all();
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
        return view($this->path_view.'.create')
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'nombre' => 'required|max:30',
            'descripcion' => 'nullable|max:255'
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
        $categoria=new Categoria();
        $categoria->nombre=$request->nombre;
        $categoria->descripcion=$request->descripcion;
//        $categoria->codigo="11";
        $categoria->id_usuario=$id_usuario;
        $categoria->save();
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $datos=Categoria::find($id);
        //return $datos;
        return view($this->path_view.'.edit')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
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
            'nombre' => 'required|max:30',
            'descripcion' => 'nullable|max:255'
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
        $categoria=Categoria::find($id);
        $categoria->nombre=$request->nombre;
        $categoria->descripcion=$request->descripcion;
        $categoria->id_usuario=$id_usuario;
        $categoria->update();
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
        $categoria=Categoria::find($id);
        if($categoria->estado=='A')
            $categoria->estado='X';
        else
            $categoria->estado='A';        
        $categoria->update();
        return url($this->path_controller);
    }
}
