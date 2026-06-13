<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function listar(): JsonResponse
    {

        if(!User::exists()){
            return response()->json([
                'status' => false,
                'mensagem' => 'Nenhum usuario encontrado',
                'data'  => []
            ], 404);
        }

        return response()->json([
            'status' => true,
            'mensagem' => 'Usuarios retornados com sucesso',
            'data'  => ['Usuarios' => User::all()]
        ]);
    }

    public function buscar(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id' => 'nullable|integer',
            'email' => 'nullable|email',
            'name'  => 'nullable|string'
        ]);

        $dados = array_filter($dados, function ($dado) {
            return $dado != '';
        });

        if(!isset($dados['id']) && !isset($dados['email']) && !isset($dados['name'])){
            return response()->json([
                'status' => false,
                'mensagem' => 'Ao menos um campo deve ser enviado',
                'data'  => ['campos' => [
                        'id', 
                        'email', 
                        'name'
                        ]
                    ]
            ], 400);
        }

        $retorno = false;
        if(isset($dados['id'])){
            $retorno = User::where("id", $dados['id'])->first();
            
        }elseif(isset($dados['email'])){
            $retorno = User::where("email", $dados['email'])->first();

        }elseif(isset($dados['name'])){
            $retorno = User::where("name", $dados['name'])->first();

        }
        
        if(!$retorno){
            return response()->json([
                'status' => false,
                'mensagem' => 'Nenhum usuario encontrado',
                'data'  => []
            ], 404);
        }


        return response()->json([
            'status' => true,
            'mensagem' => 'Usuario retornado com sucesso',
            'data'  => [$retorno]
        ], 200);
    }

    public function criar(Request $request): JsonResponse
    {
        $dados = $request->validate([
                'name' => 'required|string|max:255',
                'email' => [
                        'required',
                        'email',
                        'max:255',
                        Rule::unique('users', 'email')
                    ],
                'password' => 'required|string|max:255'
        ]);

        $userCreate = new User();

        $userCreate->name = $dados['name'];
        $userCreate->email = $dados['email'];
        $userCreate->password = Hash::make($dados['password']);

        $userCreate->save();

        return response()->json([
            'status' => true,
            'mensagem' => 'Usuario criado com sucesso',
            'data' => ['usuario' => $userCreate]
        ], 201);
    }

    public function atualizar(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id'   => 'required|integer',
            'name' => 'nullable|string|max:255',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($request->id)
            ]
        ]);

        $usuario = User::find($dados['id']);
        if(!$usuario){
            return response()->json([
                'status' => false,
                'mensagem' => 'Nenhum usuario encontrado',
                'data' => []
            ], 404);
        }

        $dados = array_filter($dados, function ($value) {
            return $value != '';
        });

        $usuario->fill($dados);

        if(!$usuario->isDirty()){
            return response()->json([
                'status' => false,
                'mensagem' => 'Nenhum dado foi alterado',
                'data' => []
            ], 200);
        }

        $usuario->save();

        return response()->json([
            'status' => true,
            'mensagem' => 'Usuario atualizado com sucesso',
            'data' => [$usuario]
        ], 201);
    }

    public function excluir(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id'    => 'required|integer'
        ]);

        $usuario = User::find($dados['id']);
        if(!$usuario){
            return response()->json([
                'status' => false,
                'mensagem' => 'Usuario nao encontrado',
                'data'  => []
            ], 404);
        }

        $usuario->delete();

        return response()->json([
            'status' => true,
            'mensagem' => 'Usuario excluido com sucesso',
            'data'  => []
        ], 200);
    }
}
