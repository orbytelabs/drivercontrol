<?php
 
namespace Database\Seeders;
 
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
 
class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        //Root User
        DB::table('users')->insert([
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'cpf' => Str::random(10),
            'birthday' => "1997/08/12",
            'email' => 'root',
            'password' => bcrypt("123456"),
        ]);
    }
}