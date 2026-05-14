# Mini CRM de Contatos

API REST em **Laravel 12** para gestão de contatos com cálculo de **score** orientado a regras extensíveis (**Strategy**), processamento **assíncrono** (fila), **eventos/listeners** e **broadcast** via **Laravel Reverb**.

A base de código segue **DDD**, **Clean Architecture / Hexagonal**, **SOLID** e separação explícita entre **Domain**, **Application**, **Infrastructure** e **Http**. O domínio é **PHP puro** (sem Eloquent, Facades ou helpers do Laravel).

---

## Arquitetura

### Regra de dependência

- **Domain**: entidades ricas, value objects, enums, serviços de domínio, contratos de regras de score (`ScoreRuleInterface`) e `ScoreCalculatorService`.
- **Application**: casos de uso, DTOs e **portas** — inclui `CalculateContactScoreUseCase` (cálculo isolado) e `ProcessContactScoreUseCase` (orquestra fila, persistência e notificação).
- **Infrastructure**: Eloquent, **Observer** de normalização de telefone (`ContactModelObserver`), repositório, Jobs, Events, Listeners, Broadcasting.
- **Http**: controllers finos, Form Requests, API Resources e rotas — apenas orquestração e tradução HTTP ↔ DTOs.

### Fluxo do score (`POST /api/contacts/{id}/process-score`)

1. **Http** valida e chama `ProcessContactScoreUseCase::enqueue`.
2. O caso de uso marca o contato como `processing`, persiste e pede ao **dispatcher** para enfileirar `ProcessContactScoreJob`.
3. O **Job** executa `ProcessContactScoreUseCase::executeQueued`: usa `CalculateContactScoreUseCase` + Strategy no domínio, aplica `sleep` via `SleeperInterface`, persiste `score`, `processed_at` e `active`.
4. O notificador de infra dispara o evento Laravel `ContactScoreProcessed`.
5. `LogContactScoreListener` registra log estruturado.
6. `BroadcastContactScoreListener` emite `ContactScoreBroadcast` no canal público `contacts.{id}` (nome do evento no fio: `ContactScoreProcessed`).

Em falha não tratada no job, `failProcessing` marca o contato como `failed` (tentativas do job: `1`).

### Strategy Pattern (score)

`ScoreCalculatorService` recebe um iterável de `ScoreRuleInterface` (implementações pequenas, **SRP**). Novas regras são adicionadas como novas classes e registradas no container (**OCP**), sem alterar o serviço de cálculo.

Regras atuais:

| Regra                 | Pontos | Critério resumido                                      |
|-----------------------|--------|--------------------------------------------------------|
| `CorporateEmailRule`  | +20    | Domínio **não** é de e-mail consumer comum           |
| `BrazilEmailRule`     | +10    | Domínio termina com `.br`                            |
| `FullNameRule`        | +10    | Nome com **duas ou mais** palavras                     |
| `SaoPauloPhoneRule`   | +20    | DDD entre **11 e 19** (faixa definida no requisito)    |
| `OtherStatePhoneRule` | +10    | Telefone válido com DDD **fora** da faixa 11–19      |

---

## Estrutura de pastas (principal)

```text
app/
├── Application/        # Casos de uso, DTOs, portas
├── Domain/             # Núcleo desacoplado do Laravel
├── Infrastructure/     # Eloquent, Jobs, Events, Listeners, Broadcasting
└── Http/               # Controllers, Requests, Resources
config/contacts.php     # Delay simulado de processamento (segundos)
routes/api.php          # Rotas REST + process-score
```

---

## Requisitos

- PHP **8.2+** (recomendado **8.3**)
- Composer
- Extensão **pdo_sqlite** (para testes com SQLite em memória) **ou** MySQL/PostgreSQL para ambiente local
- **Redis** (fila em produção / dev com `QUEUE_CONNECTION=redis`)
- **Node** (opcional, apenas se for trabalhar com o frontend Vite padrão do Laravel)

---

## Como rodar o projeto

```bash
cp .env.example .env
composer install
php artisan key:generate
```

Configure o banco em `.env` (ex.: SQLite):

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Crie o arquivo SQLite e rode as migrações:

```bash
type NUL > database\database.sqlite   # Windows PowerShell: New-Item ...
php artisan migrate
```

Suba a API:

```bash
php artisan serve
```

### Laravel Sail (Docker)

O projeto inclui `laravel/sail` em `require-dev`. Para subir **PHP + Redis + MySQL** (ou stack que escolheres no `docker-compose` do Sail):

```bash
cp .env.example .env
composer install
php ./vendor/bin/sail up -d
php ./vendor/bin/sail artisan key:generate
php ./vendor/bin/sail artisan migrate
```

Comandos de fila e Reverb dentro do container:

```bash
php ./vendor/bin/sail artisan queue:work redis
php ./vendor/bin/sail artisan reverb:start
```

Testes:

```bash
php ./vendor/bin/sail artisan test
```

Endpoints (prefixo `api`):

| Método | URI                               | Descrição              |
|--------|-----------------------------------|------------------------|
| GET    | `/api/contacts`                   | Lista paginada         |
| POST   | `/api/contacts`                   | Cria contato           |
| GET    | `/api/contacts/{id}`              | Detalhe                |
| PUT    | `/api/contacts/{id}`              | Atualiza               |
| DELETE | `/api/contacts/{id}`              | Soft delete            |
| POST   | `/api/contacts/{id}/process-score`| Enfileira cálculo score|

Query string de listagem: `page`, `per_page` (máx. 100).

---

## Fila (Redis)

`.env` sugerido:

```env
QUEUE_CONNECTION=redis
REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

Worker:

```bash
php artisan queue:work redis --sleep=1 --tries=1
```

---

## Reverb (WebSocket)

Gere credenciais (se ainda não existirem no `.env`):

```bash
php artisan reverb:install
```

`.env` típico:

```env
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=local
REVERB_APP_KEY=local-key
REVERB_APP_SECRET=local-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

Servidor Reverb:

```bash
php artisan reverb:start
```

### Intreface (frontend) para teste de canal 

Usar rota {BASEURL}/channel/{id} (ex.: http://127.0.0.1:8000/channel/1)

{id} se refere a entidade `contacts` como indicação de qual canal esperar retorno.


O nome do evento no cliente leva o ponto (`.ContactScoreProcessed`) por causa de `broadcastAs()`.

---

## Testes

```bash
php artisan test
```

- **Unitários**: value objects, regras de score, `ScoreCalculatorService`, caso de uso com repositório em memória.
- **Feature**: CRUD HTTP, fila (`Bus::fake`), processamento síncrono com `QUEUE_CONNECTION=sync` e evento `ContactScoreProcessed`.

> Os testes de feature usam SQLite (`DB_DATABASE=:memory:`). É necessário habilitar a extensão **`pdo_sqlite`**. Caso ela não esteja disponível, os testes de banco são **ignorados** automaticamente com mensagem explícita.

Variáveis úteis em `phpunit.xml`:

- `CONTACT_SCORE_PROCESSING_DELAY=0` — evita `sleep` longo nos testes.
- `QUEUE_CONNECTION=sync` — executa o job na mesma requisição.

---

## DDD (resumo aplicado ao projeto)

- **Linguagem ubíqua**: contato, status, score, processamento.
- **Modelo rico**: `Contact` concentra transições válidas de estado (`startScoreProcessing`, `completeScoreProcessing`, `markScoreProcessingFailed`).
- **Value Objects**: `Email`, `Phone` garantem invariantes.
- **Domain Service**: `ScoreCalculatorService` orquestra regras puras.
- **Anti-corrupção**: repositório Eloquent traduz `ContactModel` ↔ `Contact`.

## Strategy Pattern (resumo)

Cada regra implementa `ScoreRuleInterface` com `contribute(ScoreContext $context): int`. O serviço percorre a coleção somando pontos. Novas regras **não exigem** alteração do serviço, apenas composição no `AppServiceProvider`.

## Configuração extra

`config/contacts.php`:

- `score_processing_delay_seconds` — simula latência de processamento (usado pelo caso de uso via `ScoreProcessingDelayInterface`).

Variável de ambiente: `CONTACT_SCORE_PROCESSING_DELAY`.