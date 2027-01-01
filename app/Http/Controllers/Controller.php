<?php

namespace App\Http\Controllers;

use App\Models\User;

abstract class Controller
{
    protected function currentStudent(): User
    {
        return User::where('email', 'student@example.com')
            ->firstOrFail();
    }
}