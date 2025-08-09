<?php

namespace App\Http\Controllers;
use App\Entrevistado;
use Illuminate\Http\Request;

class EntrevistadoController extends Controller
{
   /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    var $path_view          ="admin.entrevistado";
    var $path_controller    ="entrevistado";
    var $title              ="Entrevistado";
    public function index()
    {
        $datos=Entrevistado::all();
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
        //return $request->all();
        $this->validate($request,[
            'nombre' => 'required|max:30',
            'apellido_paterno' => 'nullable|max:30|alpha',
            'apellido_materno' => 'nullable|max:30|alpha',
            'telefono' => 'nullable|max:15|alpha_dash',
            'institucion' => 'nullable|max:150',
            'cargo' => 'nullable|max:150'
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
        $entrevistado=new Entrevistado();
        $entrevistado->nombre=$request->nombre;
        $entrevistado->paterno=$request->apellido_paterno;
        $entrevistado->materno=$request->apellido_materno;
        $entrevistado->telefono=$request->telefono;
        $entrevistado->institucion=$request->institucion;
        $entrevistado->cargo=$request->cargo;
        $entrevistado->id_usuario=$id_usuario;
        $entrevistado->save();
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
        $datos=Entrevistado::find($id);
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
            'apellido_paterno' => 'nullable|max:30|alpha',
            'apellido_materno' => 'nullable|max:30|alpha',
            'telefono' => 'nullable|max:15|alpha_dash',
            'institucion' => 'nullable|max:150',
            'cargo' => 'nullable|max:150'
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
        $entrevistado=Entrevistado::find($id);
        $entrevistado->nombre=$request->nombre;
        $entrevistado->paterno=$request->apellido_paterno;
        $entrevistado->materno=$request->apellido_materno;
        $entrevistado->telefono=$request->telefono;
        $entrevistado->institucion=$request->institucion;
        $entrevistado->cargo=$request->cargo;
        $entrevistado->id_usuario=$id_usuario;
        $entrevistado->update();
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
        $entrevistado=Entrevistado::find($id);
        if($entrevistado->estado=='A')
            $entrevistado->estado='X';
        else
            $entrevistado->estado='A';        
        $entrevistado->update();
        return url($this->path_controller);
    }
}
