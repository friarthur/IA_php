# 🧠 Teste de Integração PHP + Ollama (IA Local)

Este projeto é um teste prático de integração entre **PHP** e o **Ollama**, permitindo enviar mensagens para um modelo de IA **rodando localmente** e receber respostas diretamente no navegador.

## 🚀 Objetivo

O intuito é simular uma conversa com uma IA local, sem depender de serviços pagos ou APIs externas, garantindo **custo zero** e **total controle dos dados**.

## 📦 Tecnologias Utilizadas

- **PHP 8+**
- **Ollama** (para execução local de modelos LLM)
- **Modelo**: [`phi3:mini`](https://ollama.com/library/phi3:mini) (leve, rápido e ideal para testes)
- **cURL** (para comunicação com a API local do Ollama)

## 💻 Requisitos

Antes de rodar o projeto, você precisa ter instalado:

1. **[Ollama](https://ollama.com/download)** — compatível com Windows, Linux e macOS.
2. **PHP 8 ou superior**.
3. Um modelo instalado no Ollama (exemplo):
   ```bash
   ollama pull phi3:mini
