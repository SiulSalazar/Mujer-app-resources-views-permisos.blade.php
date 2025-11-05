<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;
class usersystem extends Controller
{
    public function index(Request $request)
    {
        $tag = $request->input('cedula');
    
        $users = User::where('cedula', $tag)->get();
        return response()->json([
            "result" => $users
        ], Response::HTTP_OK);
    }
}
