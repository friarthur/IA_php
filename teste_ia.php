<?php
// teste_ia.php
header('Content-Type: text/html; charset=utf-8');

$OLLAMA_API = "http://127.0.0.1:11434/api/generate";
$MODEL = "phi3:mini"; // modelo instalado no seu PC

// Receber mensagem do usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['mensagem'] ?? '');

    if ($input !== '') {
        $payload = [
            "model" => $MODEL,
            "prompt" => $input,
            "options" => [
                "temperature" => 0.7,
                "num_predict" => 200
            ],
            "stream" => true // streaming ativado
        ];

        $ch = curl_init($OLLAMA_API);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

        $resposta = curl_exec($ch);
        curl_close($ch);

        if ($resposta) {
            $linhas = explode("\n", trim($resposta));
            $textoFinal = "";

            foreach ($linhas as $linha) {
                if (trim($linha) === '') continue;
                $json = json_decode($linha, true);
                if (isset($json['response'])) {
                    $textoFinal .= $json['response'];
                }
            }

            echo $textoFinal ?: "❌ Erro: IA não retornou conteúdo.";
        } else {
            echo "❌ Erro: Não foi possível conectar ao Ollama.";
        }
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Chat IA - Ollama</title>
    <style>
       body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 0; }
#chat { max-width: 700px; margin: auto; padding: 20px; }
.message { padding: 10px; margin: 5px 0; border-radius: 10px; max-width: 80%; }
.user { background: #007bff; color: #fff; margin-left: auto; text-align: right; }
.bot { background: #e9ecef; color: #000; margin-right: auto; text-align: left; white-space: pre-wrap; }
#inputArea { display: flex; gap: 10px; margin-top: 15px; }
input { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
button { padding: 10px 20px; border: none; background: #28a745; color: #fff; border-radius: 5px; cursor: pointer; }
button:hover { background: #218838; }
    </style>
</head>
<body>
    <div id="chat"></div>
    <form id="form">
        <input type="text" id="mensagem" name="mensagem" placeholder="Digite sua mensagem..." style="width: 80%;" required>
        <button type="submit">Enviar</button>
    </form>

    <script>
        const chat = document.getElementById('chat');
        const form = document.getElementById('form');
        const msgInput = document.getElementById('mensagem');

        function adicionarMensagem(texto, classe) {
            const div = document.createElement('div');
            div.classList.add('msg', classe);
            div.textContent = texto;
            chat.appendChild(div);
            chat.scrollTop = chat.scrollHeight;
            return div;
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const mensagem = msgInput.value.trim();
            if (!mensagem) return;

            adicionarMensagem("Você: " + mensagem, 'user');
            msgInput.value = '';

            const typingDiv = adicionarMensagem("IA está digitando...", 'typing');

            const resposta = await fetch('', {
                method: 'POST',
                body: new URLSearchParams({ mensagem }),
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
            }).then(r => r.text());

            typingDiv.remove();

            const botDiv = adicionarMensagem("", 'bot');
            let i = 0;
            const intervalo = setInterval(() => {
                botDiv.textContent += resposta[i] ?? '';
                i++;
                if (i >= resposta.length) clearInterval(intervalo);
                chat.scrollTop = chat.scrollHeight;
            }, 25);
        });
    </script>
</body>
</html>
