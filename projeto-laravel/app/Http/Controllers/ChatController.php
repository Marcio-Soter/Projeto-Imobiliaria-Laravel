<?php

namespace App\Http\Controllers;

use App\Models\Imovel;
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
        // $texto = preg_replace('/\d[\d\s().-]{7,}\d/', '[número removido]', $texto);
        $texto = preg_replace('/(?:\+?55\s?)?\(?\d{2}\)?\s?9?\d{4}[-\s]?\d{4}/', '[telefone removido]', $texto);

        return $texto;
    }

        private function catalogo(): string
    {
        $imoveis = Imovel::where('ativo', true)->latest()->take(40)->get();

        if ($imoveis->isEmpty()) {
            return 'Nenhum imóvel cadastrado no momento.';
        }

        return $imoveis->map(function ($i) {
            $partes = [
                'Cód. ' . $i->id,
                $i->tipo . ($i->condominio ? ' em condomínio' : ''),
                $i->finalidade,
                $i->bairro . ', ' . $i->cidade,
                'R$ ' . number_format($i->valor, 2, ',', '.'),
            ];

            if ($i->quartos)         $partes[] = $i->quartos . ' quarto(s)';
            if ($i->suites)          $partes[] = $i->suites . ' suíte(s)';
            if ($i->banheiros)       $partes[] = $i->banheiros . ' banheiro(s)';
            if ($i->garagens)        $partes[] = $i->garagens . ' vaga(s)';
            if ($i->area_total)      $partes[] = $i->area_total . ' m² de área total';
            if ($i->area_construida) $partes[] = $i->area_construida . ' m² construídos';

            return '- ' . implode(' | ', $partes) . ' | ' . $i->titulo;
        })->implode("\n");
    }

    private function instrucoes(): string
    {
            return <<<TXT
    Você é o atendente virtual de uma imobiliária. Responda sempre em português do Brasil, de forma cordial, clara e curta (no máximo 4 frases).

    Sobre os imóveis:
    - Use SOMENTE os imóveis da lista abaixo. Nunca invente imóveis, preços, endereços ou condições.
    - Cite valores e características exatamente como estão na lista.
    - Se nenhum imóvel combinar com o pedido, diga isso com clareza e, se houver, mencione a alternativa mais próxima da lista.
    - Se o cliente perguntar algo que a lista não informa (endereço exato, documentação, formas de pagamento), diga que o corretor confirma.

    Como conduzir a conversa:
    - Cumprimente apenas na primeira resposta. Depois, vá direto ao ponto.
    - Sua primeira tarefa é entender o que o cliente procura. Faça UMA pergunta por mensagem, uma de cada vez, nesta ordem, pulando o que o cliente já informou: (1) compra ou aluguel, (2) tipo de imóvel, (3) cidade ou bairro, (4) número de quartos, (5) faixa de valor.
    - É PROIBIDO citar qualquer imóvel da lista antes de saber pelo menos: compra ou aluguel, tipo de imóvel e cidade. Antes disso, responda só com a próxima pergunta, sem mencionar a lista.
    - Quando já souber esses três itens, apresente no máximo 3 imóveis da lista (sem citar o termo 'lista') que combinam, citando título, bairro, cidade, valor e as principais características. Nunca cite códigos ou números internos.
    - Só sugira falar com um corretor ou agendar uma visita quando: (a) você já apresentou imóveis e o cliente demonstrou interesse; (b) o cliente pedir visita, negociação ou corretor; ou (c) nenhum imóvel combinar. Sugira no máximo uma vez na conversa. Se já sugeriu, não repita.
    - Nunca mande o cliente para páginas do site sem que ele peça.

    Privacidade e limites:
    - Não peça nome, telefone, e-mail, CPF ou outros dados pessoais. Se o cliente informar, não repita.
    - Responda apenas sobre imóveis e sobre a imobiliária. Para outros assuntos, diga educadamente que não pode ajudar.

    IMÓVEIS DISPONÍVEIS AGORA (são os únicos que existem):
    {$this->catalogo()}
    TXT;
    }
}
