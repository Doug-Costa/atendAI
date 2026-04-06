# 🧠 PROJECT MEMORY — Atend-AI (MVP)
> Arquivo de memória local para desenvolvimento acelerado. Atualizar conforme o projeto evolui.

---

## 📌 Visão Geral

**Produto:** Sistema de atendimento automatizado via WhatsApp para profissionais liberais (psicólogos, nutricionistas, dentistas, coaches, etc.)

**Objetivo MVP:** IA atende o WhatsApp da profissional, agenda horários, conhece o escopo de atendimento, possui personalidade configurável, e alimenta um CRM leve com controle financeiro.

**Público-alvo inicial:** Profissionais liberais solo ou pequenos consultórios.

---

## 🏗️ Arquitetura

### Fluxo principal

```
Cliente (WhatsApp)
  ↓
Evolution API  (recebe mensagem, dispara webhook)
  ↓
Laravel (webhook controller) → valida, sanitiza, despacha Job
  ↓
Redis Queue  (fila assíncrona — nunca bloqueia o webhook)
  ↓
Worker (queue:work) → processa Job
  ↓
IA Service (OpenAI ou DeepSeek) + Contexto do cliente + Prompt da profissional
  ↓
Laravel → monta resposta, salva histórico, atualiza CRM
  ↓
Evolution API → envia resposta ao cliente
```

### Stack técnica

| Camada | Tecnologia | Observação |
|--------|-----------|------------|
| Backend | Laravel 11 | Orquestrador principal |
| Banco | MySQL 8 | Dados relacionais |
| Cache/Fila | Redis | Fila de jobs + cache de sessão/contexto |
| Mensageria | Evolution API | Bridge WhatsApp |
| IA Principal | DeepSeek (chat) | Barato, suficiente para atendimento |
| IA Premium | OpenAI GPT-4o-mini | Feature futura / plano pago |
| Infra | Docker Compose | Todos os serviços isolados |

---

## 🐳 Containers (docker-compose)

```
app          → Laravel (PHP-FPM)
nginx        → Proxy reverso
mysql        → Banco de dados
redis        → Fila + cache
evolution    → WhatsApp bridge
worker       → php artisan queue:work (container dedicado!)
```

> ⚠️ Worker DEVE ser container separado. Nunca rodar IA síncrona dentro do webhook.

---

## 📦 Módulos do Sistema

### 1. WhatsApp Gateway
- Recebe webhook da Evolution API
- Valida assinatura / origem
- Despacha `ProcessIncomingMessageJob` para fila
- **Nunca processa IA diretamente aqui**

### 2. IA Service (`app/Services/AIService.php`)
- Monta prompt com: system prompt da profissional + histórico recente + mensagem atual
- Chama DeepSeek (padrão) ou OpenAI (premium)
- Retorna resposta + tokens usados (para controle de custo)
- Anti-loop: verifica se já respondeu a mesma msg nos últimos 30s

### 3. Agenda / Slots (`app/Services/AgendaService.php`)
- Profissional configura: dias disponíveis, horários, duração da sessão, intervalo
- Sistema gera slots livres automaticamente
- IA consulta slots e propõe horários
- Confirmação do cliente → cria Appointment no banco
- Cancelamento → libera slot + notifica profissional

### 4. CRM (`app/Models/Contact.php`)
- Campos mínimos: `id`, `name` (ou pseudônimo), `phone` (WhatsApp), `wa_jid`, `professional_id`
- Perfil gerado automaticamente pela IA com base nas conversas
- Flags automáticas: `no_show_count`, `only_asks_count`, `last_appointment_at`
- Score de recorrência / risco calculado pelo sistema

### 5. Controle Financeiro (`app/Models/Transaction.php`)
- Registra: atendimentos realizados, valores, status de pagamento
- Fluxo de caixa: entradas previstas vs realizadas
- Integração opcional com gateway (Mercado Pago / Stripe) — feature flag
- Relatórios por período para a profissional

### 6. Dashboard da Profissional
- Configurar perfil + prompt de personalidade
- Ver agenda do dia/semana
- Ver CRM: clientes ativos, red flags, recorrência
- Fluxo de caixa

---

## 🗄️ Principais Tabelas

```sql
professionals       -- conta da profissional (multi-tenant futuro)
contacts            -- clientes (CRM leve)
conversations       -- histórico de mensagens IA
appointments        -- agendamentos
availability_slots  -- horários configurados pela profissional
transactions        -- controle financeiro
ai_costs            -- log de tokens/custo por conversa
```

---

## 🤖 Estratégia de Prompt

### Layers do prompt (ordem de montagem no AIService)

```
[1] System Prompt Base (hardcoded) — regras da IA, formato de resposta
[2] Perfil da Profissional (DB) — nome, especialidade, o que atende/não atende
[3] Regras de Agenda (DB) — horários, como propor, como confirmar
[4] Personalidade (DB) — tom configurado pela profissional
[5] Perfil do Cliente (DB) — histórico resumido, flags, recorrência
[6] Histórico recente (Redis cache) — últimas N mensagens da conversa
[7] Mensagem atual do cliente
```

> Tokens são caros. Histórico: máximo últimas **10 mensagens** ou **2000 tokens** — o que vier primeiro.

### Red Flags detectados pela IA
- Cliente pergunta mas nunca agenda → `only_asks_flag`
- Cliente marcou e não apareceu 2x+ → `no_show_flag`
- Linguagem agressiva → escala para notificação humana

---

## 🔧 Variáveis de Ambiente Chave

```env
# IA
DEEPSEEK_API_KEY=
OPENAI_API_KEY=
AI_DEFAULT_PROVIDER=deepseek  # deepseek | openai

# Evolution
EVOLUTION_API_URL=http://evolution:8080
EVOLUTION_API_KEY=
EVOLUTION_INSTANCE=

# App
APP_PROFESSIONAL_ID=1  # MVP mono-tenant
QUEUE_CONNECTION=redis
```

---

## 📋 Ordem de Desenvolvimento (MVP)

### Fase 1 — Fundação (semana 1-2)
- [ ] docker-compose funcional com todos os containers
- [ ] Laravel base + migrations principais
- [ ] Evolution API conectada + webhook recebendo mensagens
- [ ] Job sendo despachado para fila Redis
- [ ] Worker processando jobs

### Fase 2 — IA Básica (semana 2-3)
- [ ] AIService com DeepSeek
- [ ] Prompt base montado com perfil da profissional
- [ ] Histórico de conversa salvo + recuperado
- [ ] Anti-loop implementado
- [ ] Resposta enviada de volta via Evolution

### Fase 3 — Agenda (semana 3-4)
- [ ] CRUD de availability_slots
- [ ] AgendaService gerando slots livres
- [ ] IA consultando e propondo horários
- [ ] Confirmação/cancelamento pelo cliente
- [ ] Notificação para profissional

### Fase 4 — CRM + Financeiro (semana 4-5)
- [ ] Cadastro automático de contato no primeiro contato
- [ ] Flags de red flag calculadas
- [ ] Janela de recorrência
- [ ] Registro de transações
- [ ] Fluxo de caixa básico

### Fase 5 — Dashboard (semana 5-6)
- [ ] Tela de configuração do perfil/prompt
- [ ] Visualização da agenda
- [ ] CRM com filtros
- [ ] Relatório financeiro

---

## ⚠️ Decisões Técnicas Importantes

| Decisão | Escolha | Motivo |
|---------|---------|--------|
| IA padrão | DeepSeek | Custo ~10x menor que OpenAI |
| Fila | Redis/Laravel Queue | Webhook não pode bloquear |
| Histórico | Redis cache + MySQL | Redis para velocidade, MySQL para persistência |
| Multi-tenant | Não no MVP | Simplifica; add depois |
| Auth dashboard | Laravel Breeze | Rápido de implementar |
| WhatsApp | Evolution API | Open source, confiável, Docker-friendly |

---

## 🚫 Anti-patterns — NUNCA FAZER

- ❌ Chamar IA dentro do WebhookController
- ❌ Guardar contexto só em memória (sem Redis/DB)
- ❌ Enviar o histórico inteiro para a IA (explodir tokens)
- ❌ Um container fazendo tudo (app + worker + cron juntos)
- ❌ Responder mensagem duplicada (sem verificação de idempotência)
- ❌ Guardar API keys em código

---

## 📁 Estrutura de Pastas Sugerida

```
app/
  Http/Controllers/
    Webhook/WhatsAppController.php
    Dashboard/...
  Jobs/
    ProcessIncomingMessageJob.php
  Services/
    AIService.php
    AgendaService.php
    EvolutionService.php
    CRMService.php
  Models/
    Professional.php
    Contact.php
    Conversation.php
    Appointment.php
    Transaction.php
docker/
  nginx/default.conf
  php/Dockerfile
  worker/Dockerfile  ← container dedicado para queue:work
```

---

## 🔗 Referências Rápidas

- Evolution API docs: https://doc.evolution-api.com
- DeepSeek API: https://platform.deepseek.com/docs
- Laravel Queues: https://laravel.com/docs/queues

---

*Última atualização: início do MVP — atualizar a cada decisão relevante.*
