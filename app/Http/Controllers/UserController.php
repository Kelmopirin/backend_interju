<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function indexWithNicknames()
    {
        $users = User::with('nicknames')->get();

        return response()->json([
            'users' => $users
        ]);
    }
}