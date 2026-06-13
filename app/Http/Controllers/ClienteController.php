<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;

class ClienteController extends Controller
{
    public function listar(): JsonResponse
    {
        if(!Cliente::exists()){
            return response()->json([
                    'status'    => false,
                    'mensagem'  => 'Nenhum cliente encontrado',
                    'data'      => []
            ]);
        }
        
        return response()->json([
            'status'    => true,
            'mensagem'  => 'Cliente retornado com sucesso',
            'data'      => ['cliente' => Cliente::all()]
        ], 200);
        
    }

    public function buscar(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $cliente = Cliente::where('email', $request->email)->first();

        if (!$cliente) {
            return response()->json([
                'status'    => false,
                'mensagem'  => 'Cliente não encontrado',
                'data'      => []
            ], 404);
        }

        return response()->json([
            'status'    => true,
            'mensagem'  => 'Cliente retornado com sucesso',
            'data'      => ['cliente' => $cliente]
        ], 200);
    }

    public function criar(Request $request): JsonResponse
    {
        $request->validate([
            'nome'  => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('clientes', 'email')
            ],
            'telefone'=> [
                'nullable',
                'regex:/^\D*(\d\D*){10,11}$/'
            ]
        ]);

        $clienteCreate = new Cliente();

        $clienteCreate->nome = $request->nome;
        $clienteCreate->email = $request->email;
        $clienteCreate->telefone = isset($request->telefone) ? $this->limparTelefone($request->telefone) : null;

        $clienteCreate->save();

        return response()->json([
                    'status'    => true,
                    'mensagem'  => 'Cliente criado com sucesso',
                    'data'      => ['cliente' => $clienteCreate]
                ], 201);
    }

    public function atualizar(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id'     => 'required|integer',
            'email' => [
                'nullable',
                'email',
                Rule::unique('clientes', 'email')->ignore($request->id)
            ],
            'nome'      => 'nullable|string|max:255',
            'telefone'  => [
                'nullable',
                'regex:/^\D*(\d\D*){10,11}$/'
            ]
        ]);

        $cliente = Cliente::find($dados['id']);
        if(!$cliente){
            return response()->json([
                'status'    => false,
                'mensagem'  => 'Cliente nao encontrado',
                'data'      => ['request' => $dados]
            ], 404);
        }

        $dadosAtualizacao = array_filter([
                'nome' => $dados['nome'] ?? null,
                'email' => $dados['email'] ?? null,
                'telefone' => isset($dados['telefone']) ? $this->limparTelefone($dados['telefone']) : null,
            ], fn ($valor) => $valor !== null);

        $cliente->fill($dadosAtualizacao);

        if (!$cliente->isDirty()) {
            return response()->json([
                'status'    => false,
                'mensagem'  => 'Nenhum dado foi alterado',
                'data'      => []
            ]);
        }

        $cliente->save();
        

        return response()->json([
            'status'    => true,
            'mensagem'  => 'Cliente atualizado com sucesso',
            'data'      => ['cliente' => $cliente->fresh()]
        ]);
    }

    public function excluir(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id' => 'required|integer'
        ]);

        $cliente = Cliente::find($dados['id']);
        if(!$cliente){
            return response()->json([
                'status'    => false,
                'mensagem'  => 'Nenhum cliente encontrado',
                'data'      => ['cliente' => $dados]
            ]);
        }

        $cliente->delete();

        return response()->json([
            'status'    => true,
            'mensagem'  => 'Cliente excluido com sucesso',
            'data'      => []
        ]);
    }

    private function limparTelefone(?string $telefone): ?string
    {
        return $telefone ? preg_replace('/\D/', '', $telefone) : null;
    }
}