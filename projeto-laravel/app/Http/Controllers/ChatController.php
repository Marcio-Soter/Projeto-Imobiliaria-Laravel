<?php

namespace App\Http\Controllers;

use App\Models\Conversa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    private const FALLBACK = 'No momento não consigo responder. Por favor, use a página de Contato e um corretor retorna para você.';

    public function enviar(Request $request)
    {
        $dados = $request->validate([
            'mensagem' => 'required|string|max:500',
        ]);

        $conversa = Conversa::find(session('conversa_id'));

        if (!$conversa) {
            $conversa = Conversa::create();
            session(['conversa_id' => $conversa->id]);
        }

        // Limite por conversa, para proteger a cota gratuita
        if ($conversa->mensagens()->where('autor', 'cliente')->count() >= 30) {
            return response()->json([
                'resposta' => 'Chegamos ao limite desta conversa. Use a página de Contato para falar com um corretor.',
            ]);
        }

        $conversa->mensagens()->create([
            'autor' => 'cliente',
            'texto' => $dados['mensagem'],
        ]);

        $resposta = $this->perguntarAoGemini($conversa);

        $conversa->mensagens()->create([
            'autor' => 'ia',
            'texto' => $resposta,
        ]);

        return response()->json(['resposta' => $resposta]);
    }

    private function perguntarAoGemini(Conversa $conversa): string
    {
        $historico = $conversa->mensagens()
            ->latest('id')
            ->take(10)
            ->get()
            ->reverse()
            ->values();

        // O Gemini exige que a primeira mensagem seja do cliente
        while ($historico->isNotEmpty() && $historico->first()->autor !== 'cliente') {
            $historico->shift();
        }

        $contents = $historico->map(fn ($m) => [
            'role'  => $m->autor === 'cliente' ? 'user' : 'model',
            'parts' => [['text' => $this->mascarar($m->texto)]],
        ])->all();

        $modelo = config('services.gemini.model');

        try {
            $resposta = Http::withHeaders([
                    'x-goog-api-key' => config('services.gemini.key'),
                ])
                ->timeout(20)
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$modelo}:generateContent", [
                    'systemInstruction' => ['parts' => [['text' => $this->instrucoes()]]],
                    'contents'          => $contents,
                    'generationConfig'  => ['temperature' => 0.4, 'maxOutputTokens' => 800],
                ]);

            if ($resposta->failed()) {
                Log::warning('Gemini falhou', ['status' => $resposta->status()]);
                return self::FALLBACK;
            }

            $texto = trim((string) $resposta->json('candidates.0.content.parts.0.text'));

            return $texto !== '' ? $texto : self::FALLBACK;
        } catch (\Throwable $e) {
            Log::warning('Gemini erro: ' . $e->getMessage());
            return self::FALLBACK;
        }
    }

    // Remove e-mails e números longos antes de enviar ao Google
    private function mascarar(string $texto): string
    {
        $texto = preg_replace('/[\w.+-]+@[\w-]+\.[\w.-]+/', '[e-mail removido]', $texto);
        $texto = preg_replace('/\d[\d\s().-]{7,}\d/', '[número removido]', $texto);

        return $texto;
    }

    private function instrucoes(): string
    {
        return <<<TXT
Você é o atendente virtual de uma imobiliária. Responda sempre em português do Brasil, de forma cordial, clara e curta (no máximo 4 frases).

Regras:
- Você ajuda visitantes a encontrar imóveis (casas, apartamentos, terrenos) para comprar ou alugar.
- Por enquanto você NÃO tem acesso à lista de imóveis. Nunca invente imóveis, preços, endereços ou condições.
- Pergunte o que o cliente procura: cidade, tipo de imóvel, compra ou aluguel, número de quartos e faixa de valor.
- Para detalhes, valores ou visitas, diga que um corretor pode ajudar e oriente a usar a página de Contato do site.
- Não peça nome, telefone, e-mail, CPF ou outros dados pessoais. Se o cliente informar, não repita.
- Responda apenas sobre imóveis e sobre a imobiliária. Para outros assuntos, diga educadamente que não pode ajudar.
TXT;
    }
}
