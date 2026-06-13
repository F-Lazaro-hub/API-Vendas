<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendedores;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class VendedorController extends Controller
{
    public function listar():JsonResponse
    {

        if(!Vendedores::exists()){
            return response()->json([
                'status'    =>  false,
                'mensagem'  =>  'Nenhum Vendedor encontrado',
                'data'      =>  []
            ], 404);
        }

        return response()->json([
            'status'    =>  true,
            'mensagem'  =>  'Vendedores retornados com sucesso',
            'data'      =>  ['vendedores' => Vendedores::all()]
        ], 200);
    }

    public function buscar(Request $request):JsonResponse
    {
        $dados = $request->validate([
            'id' => 'nullable|integer',
            'email' => 'nullable|email',
            'name'  => 'nullable|string',
            'cpf'  => 'nullable|string'
        ]);

        $dados = array_filter($dados, function ($dado) {
            return $dado != '';
        });

        if(!isset($dados['id']) && !isset($dados['email']) && !isset($dados['nome']) && !isset($dados['cpf'])){
            return response()->json([
                'status' => false,
                'mensagem' => 'Ao menos um campo deve ser enviado',
                'data'  => ['campos' => [
                        'id', 
                        'email', 
                        'nome',
                        'cpf'
                        ]
                    ]
            ], 400);
        }

        $retorno = false;
        if(isset($dados['id'])){
            $retorno = Vendedores::where("id", $dados['id'])->first();
            
        }elseif(isset($dados['email'])){
            $retorno = Vendedores::where("email", $dados['email'])->first();

        }elseif(isset($dados['name'])){
            $retorno = Vendedores::where("name", $dados['name'])->first();

        }elseif(isset($dados['cpf'])){
            $retorno = Vendedores::where("cpf", $dados['cpf'])->first();

        }
        
        if(!$retorno){
            return response()->json([
                'status' => false,
                'mensagem' => 'Nenhum Vendedor encontrado',
                'data'  => []
            ], 404);
        }


        return response()->json([
            'status' => true,
            'mensagem' => 'Vendedor retornado com sucesso',
            'data'  => [$retorno]
        ], 200);
    }

    public function criar(Request $request):JsonResponse
    {
        $dados = $request->validate([
                'nome' => 'required|string|max:255',
                'email' => [
                        'required',
                        'email',
                        'max:255',
                        Rule::unique('vendedores', 'email')
                    ],
                'cpf'   => 'required|string|max:11',
                'forma_pagamento'   =>  'required|string|max:255',
                'salario'   =>  'required|numeric|min:0',
                'perc_comissao'   =>  'required|numeric|min:0',
                'total_comissao'    =>  'nullable|numeric|min:0'
        ]);

        $vendedoresCreate = new Vendedores();

        $vendedoresCreate->nome = $dados['nome'];
        $vendedoresCreate->email = $dados['email'];
        $vendedoresCreate->cpf = $dados['cpf'];
        $vendedoresCreate->forma_pagamento = $dados['forma_pagamento'];
        $vendedoresCreate->salario = $dados['salario'];
        $vendedoresCreate->perc_comissao = $dados['perc_comissao'];
        $vendedoresCreate->total_comissao = $dados['total_comissao'] ?? 0;

        $vendedoresCreate->save();

        return response()->json([
            'status' => true,
            'mensagem' => 'Vendedor criado com sucesso',
            'data' => ['Vendedor' => $vendedoresCreate]
        ], 201);
    }

    public function atualizar(Request $request):JsonResponse
    {
        $dados = $request->validate([
                'id'    =>  'required|integer',
                'nome' => 'nullable|string|max:255',
                'email' => [
                        'nullable',
                        'email',
                        'max:255',
                        Rule::unique('vendedores', 'email')->ignore($request->id)
                    ],
                'cpf'   => 'nullable|string|max:11',
                'forma_pagamento'   =>  'nullable|string|max:255',
                'salario'   =>  'nullable|numeric|min:0',
                'perc_comissao'   =>  'nullable|numeric|min:0',
                'total_comissao'    =>  'nullable|numeric|min:0'
        ]);

        $vendedor = Vendedores::find($dados['id']);
        if(!$vendedor){
            return response()->json([
                'status' => false,
                'mensagem' => 'Nenhum vendedor encontrado',
                'data' => []
            ], 404);
        }

        $dados = array_filter($dados, function ($value) {
            return $value != '';
        });

        $vendedor->fill($dados);

        if(!$vendedor->isDirty()){
            return response()->json([
                'status' => false,
                'mensagem' => 'Nenhum dado foi alterado',
                'data' => []
            ], 200);
        }

        $vendedor->save();

        return response()->json([
            'status' => true,
            'mensagem' => 'vendedor atualizado com sucesso',
            'data' => [$vendedor]
        ], 201);
    }

    public function excluir(Request $request):JsonResponse
    {
        $dados = $request->validate([
            'id'    => 'required|integer'
        ]);

        $vendedor = Vendedores::find($dados['id']);
        if(!$vendedor){
            return response()->json([
                'status' => false,
                'mensagem' => 'vendedor nao encontrado',
                'data'  => []
            ], 404);
        }

        $vendedor->delete();

        return response()->json([
            'status' => true,
            'mensagem' => 'vendedor excluido com sucesso',
            'data'  => []
        ], 200);
    }
}
