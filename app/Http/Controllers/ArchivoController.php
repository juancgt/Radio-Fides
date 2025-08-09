<?php

namespace App\Http\Controllers;
use App\Archivo;
use Illuminate\Http\Request;

class ArchivoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    var $path_view          ="admin.archivo";
    var $path_controller    ="archivo";
    var $title              ="Archivo";
    public function index()
    {
        /*$datos=Nota::all();
        return view($this->path_view.'.index')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
            ->with('title',$this->title);*/
    }
   
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        /*$autor=Autor::where('estado','A')->get();
        $categoria=Categoria::where('estado','A')->get();
        return view($this->path_view.'.create')
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('autor',$autor)
            ->with('categoria',$categoria);*/
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //$prueba=$request->audio[0];
        //return $prueba;
        //$prueba=base64_encode(file_get_contents($prueba));
        if(sizeof($request->file())>0)
        {
            $id_nota=$request->id;
            $con=0;
            foreach($request->audio as $file)
            {
                if($file)
                {
                    $audio=base64_encode(file_get_contents($file));
                    //return var_dump($archivo);
                    $name="Potosi_".date("m-d-y")."_".$file->getClientOriginalName();
                    $file->move(public_path().'/grabaciones/',$name);
                    $con++;
                      
                    $id_usuario= \Auth::id();
                    $archivo= new Archivo();
                    $archivo->ruta="/grabaciones/";
                    $archivo->archivo=$audio;
                    $archivo->nombre=$name;
                    $archivo->id_usuario=$id_usuario;
                    $archivo->id_nota=$id_nota;
                    $archivo->save();
    
                    //return $name;
                    //return "existe";
                }
                //return $file;
            }
            return response()->json(array('response' => 'asdasdasdasd', 'dirupload' => 'grabaciones', 'total' => $con));
        }
        else
        {
            return response()->json(array('response' => 'asdasdasdasd', 'dirupload' => 'grabaciones', 'total' => 0));
        }
        
        /*$this->validate($request,[
            'titulo' => 'required',
            'categoria' => 'required|numeric',
            'autor' => 'required|numeric',
            'descripcion' => 'required'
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
        $nota->id_autor=$request->autor;
        $nota->id_usuario=$id_usuario;
        $nota->save();
        return url($this->path_controller);*/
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
        /*$autor=Autor::where('estado','A')->get();
        $categoria=Categoria::where('estado','A')->get();*/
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
        /*$datos=Categoria::find($id);
        //return $datos;
        return view($this->path_view.'.edit')
            ->with('path_controller',$this->path_controller)
            ->with('datos',$datos)
            ->with('title',$this->title)
            ->with('id',$id);*/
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
        /*$this->validate($request,[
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
        return url($this->path_controller);*/
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $array = explode("-", $id);
        //return $array;
        $archivo=Archivo::find($array[0]);
        $archivo->delete();
        /*$detalle_entrada=Detalle_entrada::find($array[0]);
        if($detalle_entrada->estado=='A')
            $detalle_entrada->estado='X';
        else
            $detalle_entrada->estado='A';        
        $detalle_entrada->update();*/
        return url('nota/'.$array[1]);
    }
}
