<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
final class CreateSuperAdmin extends Command {
    protected $signature='emnex:super-admin';
    protected $description='Create a new EMNEX super administrator';
    public function handle(): int {
        $name=$this->ask('Name'); $email=$this->ask('Email'); $password=$this->secret('Password (minimum 12 characters)'); $confirmation=$this->secret('Confirm password');
        $v=Validator::make(compact('name','email','password','confirmation'),['name'=>'required|string|max:255','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:12|max:128','confirmation'=>'same:password']);
        if ($v->fails()) { foreach ($v->errors()->all() as $error) $this->error($error); return self::FAILURE; }
        DB::transaction(function () use ($name,$email,$password) {
            $role=DB::table('platform_roles')->where('code','super_admin')->first();
            if (!$role) throw new \RuntimeException('Run EmnexAccessSeeder first.');
            $user=new User(); $user->name=$name; $user->email=$email; $user->password=Hash::make($password); $user->save();
            DB::table('platform_role_assignments')->insert(['platform_role_id'=>$role->id,'user_id'=>$user->id,'created_at'=>now(),'updated_at'=>now()]);
        });
        $this->info('Super administrator created.'); return self::SUCCESS;
    }
}
