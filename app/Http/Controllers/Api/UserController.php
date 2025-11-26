<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function index()
    {
        return response()->json([
            'message' => 'listado de datos'
        ]);
    }

    public function store()
    {
        return response()->json(
            [
                'message' => "Registrar usuario"
            ]
        );
    }

    public function show($user)
    {
        return response()->json([
            'message' => 'Usuario Recuperado ' . $user
        ]);
    }

    public function update($user)
    {
        return response()->json([
            'message' => 'Uuario actualizado :' . $user
        ]);
    }

    public function destroy($user)
    {
        return response()->json([
            'message' => 'Uusario Eliminado'
        ]);
    }
}
