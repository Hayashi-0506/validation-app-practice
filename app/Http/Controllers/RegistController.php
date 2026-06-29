<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegisterRequest;
use Illuminate\Support\Facades\DB;

class RegistController extends Controller
{
    public function index()
    {
        return view('/register');
    }

    public function store(StoreRegisterRequest $request)
    {
        $validated = $request->validated();

        DB::table('users')->insert($validated);

        return redirect('/register');
    }
}
