<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::updateOrCreate(['email'=>'admin@siakad.test'], [
            'name'=>'Administrator SIAKAD',
            'password'=>'password'
        ]);
    }
}
