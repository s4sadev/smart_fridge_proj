<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlimentosController;
use Illuminate\Support\Facades\Http;


use Illuminate\Support\Facades\Config;


use App\Models\Receita;
use App\Models\Alimentos;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/





Route::get('/receita', function () {
    $apikey = config('services.huggingface.api_key');

    // pegar os  dados da tabela
    $frases = [];
    // pegar todos os alimentos da tabela
    $alimentos = Alimentos::all();

    foreach($alimentos as $alimento){
        $frases[] = "{$alimento->quantidade} {$alimento->unidade_medida} de {$alimento->nome}, ";

    }
    $ingredientes = implode($frases);
    $prompt = "Voce é um chef famoso por ter a habilidade de criar receita a partir de qualquer ingrediente, voce sempre busca ser objetivo e organizado, seu amigo te perguntou se é possivel fazer uma receita apenas com o(os) ingrediente(s) a seguir, tente ajuda-lo, informe no maximo 2 receitas, nao crie receitas com ingredientes obrigatorios que o seu amigo nao possui, indique os ingredientes, medidadas, modo de preparo de forma simples e resumida: {$ingredientes}"; // AQUI EU ESTOU COLOCANDO NO CORPINHO DA REQUISIÇÃO O INPUT DE TEXTO, QUE IRÁ RECEBER O COMANDO

    $response = Http::timeout(30)->withHeaders([
        'Authorization' => 'Bearer ' . $apikey,
        'Content-Type' => 'application/json',
    ])->post('https://router.huggingface.co/v1/chat/completions', [
        'messages'=>[
                [
                    'role'=> 'user',
                    'content' => $prompt,
                    
                ]
            ],
            'model' => 'meta-llama/Llama-3.1-8B-Instruct',
            'max_tokens'=>400,
            'temperature'=> 0.7,
            'stream'=>false
    
        ]);
    
    $receita = $response->json()['choices'][0]['message']['content'] ?? 'Receita não encontrada';
    
    \App\Models\Receita::create([
        'receita' => $receita,
    ]);
    
    return response()->json(['receita' => $receita, 'ingredientes'=>$ingredientes, 'prompt' => $prompt]);
});
    
// salvar a receita

// alimentos

Route::apiResource('alimentos', AlimentosController::class);