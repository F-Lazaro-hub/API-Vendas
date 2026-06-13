<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Venda;
use App\Models\Produto;
use App\Models\Vendedores;
use Illuminate\Validation\Rule;

class VendasController extends Controller
{
    public function listar():JsonResponse
    {

        if(!Venda::exists()){
            return response()->json([
                'status'    =>  false,
                'mensagem'  =>  'Nenhuma Venda encontrada',
                'data'      =>  []
            ], 404);
        }

        return response()->json([
            'status'    =>  true,
            'mensagem'  =>  'Vendas retornadas com sucesso',
            'data'      =>  ['vendas' => Venda::all()]
        ], 200);
    }

    public function buscar(Request $request):JsonResponse
    {
        $dados = $request->validate([
            'id'            => 'nullable|integer',
            'produto_id'    => 'nullable|integer',
            'vendedor_id'   => 'nullable|integer'
        ]);

        $dados = array_filter($dados, function ($dado) {
            return $dado != '';
        });

        if(!isset($dados['id']) && !isset($dados['produto_id']) && !isset($dados['vendedor_id'])){
            return response()->json([
                'status' => false,
                'mensagem' => 'Ao menos um campo deve ser enviado',
                'data'  => ['campos' => [
                        'id',
                        'produto_id',
                        'vendedor_id',
                        ]
                    ]
            ], 400);
        }

        $retorno = false;
        if(isset($dados['id'])){
            $retorno = Venda::find($dados['id']);
            
        }elseif(isset($dados['produto_id'])){
            $retorno = Venda::find($dados['produto_id']);

        }elseif(isset($dados['vendedor_id'])){
            $retorno = Venda::find($dados['vendedor_id']);

        }
        
        if(!$retorno){
            return response()->json([
                'status' => false,
                'mensagem' => 'Nenhuma Venda encontrada',
                'data'  => []
            ], 404);
        }


        return response()->json([
            'status' => true,
            'mensagem' => 'Venda retornada com sucesso',
            'data'  => [$retorno]
        ], 200);
    }

    public function criar(Request $request):JsonResponse
    {
        $dados = $request->validate([
                'produto_id'    => [
                    'required',
                    'integer',
                    Rule::exists('produtos', 'id')
                ],
                'vendedor_id'   => [
                    'required',
                    'integer',
                    Rule::exists('vendedores', 'id')
                ],
                'quantidade'    => 'required|integer'
        ]);

        $produto = Produto::find($dados['produto_id']);
        $vendedor = Vendedores::find($dados['vendedor_id']);

        $valorVenda = ($dados['quantidade'] * $produto['preco']);
        $valorComissao = ($valorVenda * ($vendedor['perc_comissao'] / 100));
        $comissaoTotal = $valorComissao + $vendedor['total_comissao'];

        
        $vendasCreate = new Venda();
        $vendasCreate->produto_id = $dados['produto_id'];
        $vendasCreate->vendedor_id = $dados['vendedor_id'];
        $vendasCreate->quantidade = $dados['quantidade'];
        $vendasCreate->valor = $valorVenda;
        $vendasCreate->save();

        
        $vendedor->fill([
            'total_comissao' => $comissaoTotal
        ]);
        $vendedor->save();

        return response()->json([
            'status' => true,
            'mensagem' => 'Venda criada com sucesso',
            'data' => ['Venda' => $vendasCreate, 'Comissao' => $valorComissao]
        ], 201);
    }

    public function atualizar(Request $request):JsonResponse
    {
        

        return response()->json([
            'status' => true,
            'mensagem' => 'venda atualizada com sucesso',
            'data' => []
        ], 201);
    }

    public function excluir(Request $request):JsonResponse
    {
        $dados = $request->validate([
            'id'    => 'required|integer'
        ]);

        $venda = Venda::find($dados['id']);
        if(!$venda){
            return response()->json([
                'status' => false,
                'mensagem' => 'venda nao encontrada',
                'data'  => []
            ], 404);
        }

        $vendedor = Vendedores::find($venda['vendedor_id']);

        $valorComissao = ($venda['valor'] * ($vendedor['perc_comissao'] / 100));
        $comissaoTotal = $vendedor['total_comissao'] - $valorComissao;

        $vendedor->fill([
            'total_comissao' => $comissaoTotal
        ]);

        $venda->delete();
        
        $vendedor->save();


        return response()->json([
            'status' => true,
            'mensagem' => 'venda excluida com sucesso',
            'data'  => [
                'venda' => $venda, 
                'comissao_removida' => $valorComissao
                ]
        ], 200);
    }
}
