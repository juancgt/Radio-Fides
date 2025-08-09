<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);
        DB::table('perfil')->insert([
            'nombre'  => 'ADMINISTRADOR',
            'paterno'     => 'ADMINISTRADOR',
            'materno'     => '',
            'ci'     => '99998888',
            'direccion'     => 'CALLE',
            'telefono'     => '11122',
            'foto'     => '',
        ]);

        DB::table('users')->insert([
            'name'  => 'admin',
            'email'     => 'admin@gmail.com',
            'password'  => bcrypt('123456'),
            'id_perfil' => '1',
        ]);


        DB::table('permissions')->insert([
            'name' => 'ROLES',
            'display_name' => 'ROLES',
            'description' => 'ROLES'
        ]);
        DB::table('permissions')->insert([
            'name' => 'USUARIO',
            'display_name' => 'USUARIO',
            'description' => 'USUARIO'
        ]);
        DB::table('permissions')->insert([
            'name' => 'CATEGORIA',
            'display_name' => 'CATEGORIA',
            'description' => 'CATEGORIA'
        ]);
        DB::table('permissions')->insert([
            'name' => 'ENTREVISTADO',
            'display_name' => 'ENTREVISTADO',
            'description' => 'ENTREVISTADO'
        ]);
        DB::table('permissions')->insert([
            'name' => 'NOTA',
            'display_name' => 'NOTA',
            'description' => 'NOTA'
        ]);

        DB::table('permissions')->insert([
            'name' => 'BUSCADOR',
            'display_name' => 'BUSCADOR',
            'description' => 'BUSCADOR'
        ]);

        DB::table('permissions')->insert([
            'name' => 'DESCARGAR',
            'display_name' => 'DESCARGAR',
            'description' => 'DESCARGAR'
        ]);

        DB::table('permissions')->insert([
            'name' => 'ELIMINAR NOTA',
            'display_name' => 'ELIMINAR_NOTA',
            'description' => 'ELIMINAR NOTA'
        ]);

        DB::table('roles')->insert([
            'name' => 'ADMINISTRADOR',
            'display_name' => 'ADMINISTRADOR',
            'description' => 'ADMINISTRADOR'
        ]);

        DB::table('permission_role')->insert([
            'permission_id' => '1',
            'role_id' => '1'
        ]);

        DB::table('role_user')->insert([
            'user_id' => '1',
            'role_id' => '1'
        ]);
    }
}
