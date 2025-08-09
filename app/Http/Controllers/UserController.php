<?php

namespace App\Http\Controllers;
use App\User;
use App\Role;
use App\Perfil;
use Illuminate\Http\Request;

class UserController extends Controller
{
    var $path_view          ="admin.user";
    var $path_controller    ="user";
    var $title              ="Usuario";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $datos=User::all();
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
        $role=Role::all();
        return view($this->path_view.".create")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('role',$role);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $this->validate($request,[
            'usuario' => 'required|max:30',
            'email' => 'required|max:50|email',
            'contraseña' => 'required|confirmed|min:4',
            'rol' => 'required|numeric',
            'nombre' => 'required|max:30',
            'apellido_paterno' => 'nullable|max:30|alpha',
            'apellido_materno' => 'nullable|max:30|alpha',
            'ci' => 'nullable|min:7|max:15|alpha_num',
            'direccion' => 'nullable|max:50',
            'telefono' => 'nullable|numeric|digits_between:4,15',
            'foto' => 'nullable|file',
            'usuario' => 'nullable|max:10'
        ],
        ['required'   => 'El campo :attribute es obligatorio. ',
        'different'  => 'El campo ubicacion y traslado deben ser diferente. ',
        'date'       => 'La fecha es invalida. ',
        'numeric'       => 'El campo :attribute debe contener datos numericos. ',
        'unique'       => 'El :attribute ya existe. ',
        'alpha_dash' => ' El campo :attribute solo puede contener caracteres alfanuméricos, así como guiones altos y bajos. ',
        'max' => 'El :attribute no debe ser mayor a :max caracteres. ',
        'alpha'=> 'El :attribute debe contener únicamente caracteres alfabéticos. ',
        'regex' => 'El :attribute contiene caracteres que no corresponden a un :attribute. ',
        'min' => 'El :attribute debe tener al menos :min caracteres. ',
        'digits_between' => 'El :attribute debe tener entre :min y :max dígitos. ',
        'email'=>'El correo electrónico debe ser una dirección de correo electrónico válida. ',
        'confirmed' => 'La confirmación de la :attribute no coincide. ']
        );

        $success=false;
        \DB::beginTransaction();
        try {
            
            $img = $request->foto;
            if($img!=null)
                $img=base64_encode(file_get_contents($img));

            $perfil=new Perfil();
            $perfil->nombre=$request->nombre;
            $perfil->paterno=$request->apellido_paterno;
            $perfil->materno=$request->apellido_materno;
            $perfil->ci=$request->ci;
            $perfil->direccion=$request->direccion;
            $perfil->telefono=$request->telefono; 
            $perfil->foto= $img;        
            $perfil->save();

            $user=new User();
            $user->name=$request->usuario;
            $user->email=$request->email;
            $user->item=$request->item;
            $user->password=\Hash::make($request->contraseña);
            $user->id_perfil=$perfil->id;
            $user->save();

            $user->attachRole($request->rol);

            \DB::commit();
            $success = true;
            return url($this->path_controller);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            //$error = $e->getMessage();
            \DB::rollback();
            return "false";
        }
        if($success)
        {
            return url($this->path_controller);
        }
        else
        {
            \DB::rollback();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $datos=User::find($id);
        $perfil=$datos->perfil;
        //return $perfil;
        return view($this->path_view.".show")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('datos',$datos)
            ->with('rol',$datos->roles)
            ->with('perfil',$perfil)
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

        
        $user=User::find($id);
        $perfil=$user->perfil;
        //return $datos->roles[0]->id;
        $roles=Role::all();
        return view($this->path_view.".edit")
            ->with('path_controller',$this->path_controller)
            ->with('title',$this->title)
            ->with('roles',$roles)
            ->with('user',$user)
            ->with('perfil',$perfil)
            ->with('rol',$user->roles)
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
            'usuario' => 'required|max:30',
            'email' => 'required|max:50|email',
            'rol' => 'required|numeric',
            'nombre' => 'required|max:30',
            'apellido_paterno' => 'nullable|max:30|alpha',
            'apellido_materno' => 'nullable|max:30|alpha',
            'ci' => 'nullable|min:7|max:15|alpha_num',
            'direccion' => 'nullable|max:50',
            'telefono' => 'nullable|numeric|digits_between:4,15',
            'foto' => 'nullable|file',
            'usuario' => 'nullable|max:10'
        ],
        ['required'   => 'El campo :attribute es obligatorio. ',
        'different'  => 'El campo ubicacion y traslado deben ser diferente. ',
        'date'       => 'La fecha es invalida. ',
        'numeric'       => 'El campo :attribute debe contener datos numericos. ',
        'unique'       => 'El :attribute ya existe. ',
        'alpha_dash' => ' El campo :attribute solo puede contener caracteres alfanuméricos, así como guiones altos y bajos. ',
        'max' => 'El :attribute no debe ser mayor a :max caracteres. ',
        'alpha'=> 'El :attribute debe contener únicamente caracteres alfabéticos. ',
        'regex' => 'El :attribute contiene caracteres que no corresponden a un :attribute. ',
        'min' => 'El :attribute debe tener al menos :min caracteres. ',
        'digits_between' => 'El :attribute debe tener entre :min y :max dígitos. ',
        'email'=>'El correo electrónico debe ser una dirección de correo electrónico válida. ',
        'confirmed' => 'La confirmación de la :attribute no coincide. ']
        );


        //return $request->all();
        $success=false;
        \DB::beginTransaction();
        try {
            
            $user=User::find($id);
            //return $user->perfil;
            $user->name=$request->usuario;
            $user->email=$request->email;
            $user->item=$request->item;
            if(!empty($request->contraseña))
            {
                //return $request->contraseña;
                $user->password=\Hash::make($request->contraseña);
            }
            $user->update();

            $user->roles()->sync($request->rol);

            $perfil=$user->perfil;
            $img = $request->foto;
            //return $img;
            if($img!=null)
            {
                
                $img=base64_encode(file_get_contents($img));
                //return "entro";
            }
            else
            {
                $img=$perfil->foto;
                //return "no entro";
            }
                
            //$perfil=new Perfil();
            $perfil->nombre=$request->nombre;
            $perfil->paterno=$request->apellido_paterno;
            $perfil->materno=$request->apellido_materno;
            $perfil->ci=$request->ci;
            $perfil->direccion=$request->direccion;
            $perfil->telefono=$request->telefono; 
            $perfil->foto= $img;        
            $perfil->update();

            

            \DB::commit();
            $success = true;
            return url($this->path_controller);
            
        } 
        catch (\Exception $e) 
        {
            $success = false;
            //$error = $e->getMessage();
            \DB::rollback();
            return "false";
        }
        /*if($success)
        {
            return url($this->path_controller);
        }
        else
        {
            \DB::rollback();
        }*/
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user =User::find($id);
        if($user->estado=='A')
            $user->estado='X';
        else
            $user->estado='A';
        $user->update();
        //$user->delete();
        return url($this->path_controller);
    }
}
