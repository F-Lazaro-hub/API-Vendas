<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;
use Illuminate\Http\JsonResponse;

class ProdutoController extends Controller
{
    public function listar(): JsonResponse
    {
        if(!Produto::exists()){
            return response()->json([
                'status'    =>  false,
                'mensagem'  =>  'Nenhum produto encontrado',
                'data'      =>  []
            ], 404);
        }

        return response()->json([
            'status'    =>  true,
            'mensagem'  =>  'Produtos retornados com sucesso',
            'data'      =>  ['produtos' => Produto::all()]
        ], 200);
    }

    public function buscar(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id'    =>  'nullable|integer',
            'nome'  =>  'nullable|string',
            'marca' =>  'nullable|string'
        ]);

        $dados = array_filter($dados, function ($value) {
            return $value != '';
        });

        if(empty($dados)){
            return response()->json([
                'status'    =>  false,
                'mensagem'  =>  'Informe ao menos um dado para a consulta',
                'data'      =>  [
                    'id',
                    'nome',
                    'marca'
                ]
            ], 400);
        }

        $retorno = false;
        if(isset($dados['id'])){
            $retorno = Produto::where('id', $dados['id'])->get();

        }elseif(isset($dados['nome'])) {
            $retorno = Produto::where('nome', $dados['nome'])->get();

        }elseif(isset($dados['marca'])){
            $retorno = Produto::where('marca', $dados['marca'])->get();

        }

        if(!$retorno || $retorno->isEmpty()){
            return response()->json([
                'status'    =>  false,
                'mensagem'  =>  'Nenhum produto encontrado',
                'data'  => []
            ], 200);
        }

        return response()->json([
            'status'    =>  true,
            'mensagem'  =>  'Produto retornado com sucesso',
            'data'  => ['produto' => $retorno]
        ], 200);
    }

    public function criar(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'nome'  => 'required|string',
            'marca' => 'required|string|max:255',
            'preco' =>  'required|numeric|min:0'
        ]);

        $produtos = new Produto();
        $produtos->nome = $dados['nome'];
        $produtos->marca = $dados['marca'];
        $produtos->preco = $dados['preco'];

        $produtos->save();

        return response()->json([
            'status'    =>  true,
            'mensagem'  =>  'Produto criado com sucesso',
            'data'      =>  [$produtos]
        ], 200);
    }
    
    public function atualizar(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id'    =>  'required|integer',
            'nome'  =>  'nullable|string|max:255',
            'marca' =>  'nullable|string|max:255',
            'preco' =>  'nullable|numeric|min:0'
        ]);

        $dados = array_filter($dados, function ($value) {
            return $value != '';
        });

        $produto = Produto::find($dados['id']);

        if(!$produto){
            return response()->json([
                'status'    =>  false,
                'mensagem'  =>  'Nenhum produto encontrado com o id informado',
                'data'      =>  []
            ], 404);
        }

        $produto->fill($dados);

        if(!$produto->isDirty()){
            return response()->json([
                'status'    =>  false,
                'mensagem'  =>  'Nenhum dado foi alterado',
                'data'      =>  []
            ], 200);
        }

        $produto->save();

        return response()->json([
            'status'    =>  true,
            'mensagem'  =>  'Produto atualizado com sucesso',
            'data'      =>  [$produto]
        ], 201);
    }

    public function excluir(Request $request): JsonResponse
    {

        $dados = $request->validate([
            'id' => 'required|integer'
        ]);

        $produto = Produto::find($dados['id']);
        if(!$produto){
            return response()->json([
                'status'    =>  false,
                'mensagem'  =>  'Produto nao encontrado',
                'data'      =>  []
            ], 404);
        }

        $produto->delete();

        return response()->json([
            'status'    =>  true,
            'mensagem'  =>  'Produto excluido com sucesso',
            'data'      =>  []
        ], 200);
    }
}
