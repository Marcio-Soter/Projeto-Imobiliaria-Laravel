<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Imovel;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $casas = Imovel::with('fotos')
            ->where('tipo', 'Casa')
            ->where('condominio', 0)
            ->where('ativo', true)
            ->when($request->cidade, function($query) use ($request) {
                $query->where('cidade', $request->cidade);
             })
             ->when($request->tipo, function($query) use ($request) {
                $query->where('tipo', $request->tipo);
            })
            ->when($request->finalidade, function($query) use ($request) {
                $query->where('finalidade', $request->finalidade);
            })
            ->when($request->condominio !== null && $request->condominio !== '', function($query) use ($request) {
                $query->where('condominio', $request->condominio);
            })
            ->latest()
            ->get();

        $casasCondominio = Imovel::with('fotos')
            ->where('tipo', 'Casa')
            ->where('condominio', 1)
            ->where('ativo', true)
            ->when($request->cidade, function($query) use ($request) {
                $query->where('cidade', $request->cidade);
            })
            ->when($request->tipo, function($query) use ($request) {
                $query->where('tipo', $request->tipo);
            })
            ->when($request->finalidade, function($query) use ($request) {
                $query->where('finalidade', $request->finalidade);
            })
            ->when($request->condominio !== null && $request->condominio !== '', function($query) use ($request) {
                $query->where('condominio', $request->condominio);
            })
            ->latest()
            ->get();

        $apartamentos = Imovel::with('fotos')
            ->where('tipo', 'Apartamento')
            ->where('ativo', true)
            ->when($request->cidade, function($query) use ($request) {
                $query->where('cidade', $request->cidade);
            })
            ->when($request->tipo, function($query) use ($request) {
                $query->where('tipo', $request->tipo);
            })
            ->when($request->finalidade, function($query) use ($request) {
                $query->where('finalidade', $request->finalidade);
            })
            ->when($request->condominio !== null && $request->condominio !== '', function($query) use ($request) {
                $query->where('condominio', $request->condominio);
            })
            ->latest()
            ->get();

        $terrenos = Imovel::with('fotos')
            ->where('tipo', 'Terreno')
            ->where('ativo', true)
            ->when($request->cidade, function($query) use ($request) {
                $query->where('cidade', $request->cidade);
            })
            ->when($request->tipo, function($query) use ($request) {
                $query->where('tipo', $request->tipo);
            })
            ->when($request->finalidade, function($query) use ($request) {
                $query->where('finalidade', $request->finalidade);
            })
            ->when($request->condominio !== null && $request->condominio !== '', function($query) use ($request) {
                $query->where('condominio', $request->condominio);
            })
            ->latest()
            ->get();

        return view('home', compact(
            'casas',
            'casasCondominio',
            'apartamentos',
            'terrenos'
        ));
    }
}
