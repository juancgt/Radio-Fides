<?php

namespace App\Http\Controllers;
use App\Perfil;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    //
    var $path_view          ="admin.perfil";
    var $path_controller    ="perfil";
    var $title              ="Perfil";
    public function index()
    {

    }
   
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
                
        


        $perfil=Perfil::find($id);
        /*
        $stream = fopen('data://text/plain;base64,' . base64_encode($perfil->foto),'r');
        header('Content-Type: image/png image/jpg');
        $my_bytea=stream_get_contents($stream);
        die(base64_decode($my_bytea));*/


        $data = base64_decode($perfil->foto);
        
        $im = imagecreatefromstring($data);
        
        if ($im !== false) {
            header('Content-Type: image/png image/jpg');
            imagepng($im);
            imagedestroy($im);
            return dd($im);
        }
        else {
            return "error";
        }
        
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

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

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

    }
}
