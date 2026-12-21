<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {email? : Admin email} {--name= : Display name}';

    protected $description = 'Create a CMS admin, or give an existing account admin access';

    public function handle(): int
    {
        $email = $this->argument('email') ?: text('Email', required: true);

        if ($user = User::where('email', $email)->first()) {
            $user->forceFill(['is_admin' => true])->save();
            $this->info("$email now has admin access.");

            return self::SUCCESS;
        }

        $name = $this->option('name') ?: text('Name', default: 'Admin', required: true);
        $pass = password('Password (min. 8 characters)', required: true);

        $v = Validator::make(compact('email', 'pass'), ['email' => 'email', 'pass' => 'min:8']);
        if ($v->fails()) {
            $this->error($v->errors()->first());

            return self::FAILURE;
        }

        $user = User::create(['name' => $name, 'email' => $email, 'password' => $pass]);
        $user->forceFill(['is_admin' => true])->save();
        $this->info("Admin $email created. Sign in at ".route('admin.login'));

        return self::SUCCESS;
    }
}
