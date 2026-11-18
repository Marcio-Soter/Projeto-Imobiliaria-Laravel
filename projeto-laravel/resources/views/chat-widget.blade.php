{{-- Botão flutuante --}}
<button id="chatAbrir" type="button"
    class="fixed bottom-6 right-6 z-[70] bg-blue-600 hover:bg-blue-700 text-white w-14 h-14 rounded-full shadow-xl text-2xl"
    aria-label="Abrir chat">
    <i class="fa-solid fa-comments"></i>
</button>

{{-- Janela do chat --}}
<div id="chatJanela"
    class="hidden fixed bottom-24 right-6 z-[70] w-[22rem] max-w-[calc(100vw-2rem)] h-[28rem] bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden">

    <div class="bg-blue-600 text-white px-4 py-3 flex justify-between items-center">
        <div>
            <div class="font-semibold">Atendimento</div>
            <div class="text-xs opacity-90">Tire dúvidas sobre os imóveis</div>
        </div>
        <button id="chatFechar" type="button" aria-label="Fechar chat">✕</button>
    </div>

    <div id="chatMensagens" class="flex-1 overflow-y-auto p-4 space-y-3 bg-gray-50 text-sm"></div>

    <div class="p-3 border-t flex gap-2">
        <input id="chatTexto" type="text" maxlength="500"
            placeholder="Digite sua mensagem..."
            class="flex-1 border rounded-lg px-3 py-2 text-sm">
        <button id="chatEnviar" type="button"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 rounded-lg">
            <i class="fa-solid fa-paper-plane"></i>
        </button>
    </div>
</div>

<script>
(function () {
    const janela = document.getElementById('chatJanela');
    const abrir  = document.getElementById('chatAbrir');
    const fechar = document.getElementById('chatFechar');
    const lista  = document.getElementById('chatMensagens');
    const campo  = document.getElementById('chatTexto');
    const enviar = document.getElementById('chatEnviar');
    let enviando = false;

    function adicionar(texto, quem) {
        const balao = document.createElement('div');
        balao.className = quem === 'cliente'
            ? 'ml-auto max-w-[80%] bg-blue-600 text-white rounded-2xl rounded-br-sm px-3 py-2'
            : 'mr-auto max-w-[80%] bg-white border rounded-2xl rounded-bl-sm px-3 py-2';
        balao.textContent = texto;
        lista.appendChild(balao);
        lista.scrollTop = lista.scrollHeight;
        return balao;
    }

    async function enviarMensagem() {
        const texto = campo.value.trim();
        if (!texto || enviando) return;

        enviando = true;
        enviar.disabled = true;
        adicionar(texto, 'cliente');
        campo.value = '';

        const balao = adicionar('Digitando...', 'atendente');

        try {
            const r = await fetch("{{ route('chat.enviar') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ mensagem: texto }),
            });

            if (r.status === 429) {
                balao.textContent = 'Você enviou mensagens demais. Aguarde um instante e tente de novo.';
            } else if (!r.ok) {
                balao.textContent = 'Não consegui responder agora. Tente novamente em instantes.';
            } else {
                const dados = await r.json();
                balao.textContent = dados.resposta;
            }
        } catch (e) {
            balao.textContent = 'Sem conexão no momento. Tente novamente.';
        }

        lista.scrollTop = lista.scrollHeight;
        enviando = false;
        enviar.disabled = false;
        campo.focus();
    }

    abrir.addEventListener('click', function () {
        janela.classList.toggle('hidden');
        if (!janela.classList.contains('hidden') && lista.children.length === 0) {
            adicionar('Olá! Sou o atendente virtual. Como posso ajudar?', 'atendente');
        }
        campo.focus();
    });

    fechar.addEventListener('click', function () {
        janela.classList.add('hidden');
    });

    enviar.addEventListener('click', enviarMensagem);

    campo.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            enviarMensagem();
        }
    });
})();
</script>