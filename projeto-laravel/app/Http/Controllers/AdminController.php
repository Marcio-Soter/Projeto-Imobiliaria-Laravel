<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Models\Imovel;
use App\Models\Usuario;

class AdminController extends Controller
{
   public function index()
    {
        // return view('admin.dashboard');
         $totalImoveis = Imovel::count();
        $totalUsuarios = Usuario::count();
        $ultimosImoveis = Imovel::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalImoveis',
            'totalUsuarios',
            'ultimosImoveis'
        ));
    }
}
