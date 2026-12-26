# AbacatePay PHP

SDK PHP para a [API v2 da AbacatePay](https://docs.abacatepay.com/pages/comecar/sobre): checkout, Pix, boleto, cartão, assinaturas, saques e webhooks.

Não é um SDK oficial. Em dezembro de 2026 o SDK PHP da AbacatePay só atende a v1; para a v2, os oficiais são os de Node.js e Ruby.

- PHP 8.3 ou mais novo, com as extensões `curl` e `json`. Nenhuma outra dependência.
- Entradas e respostas tipadas. **Todo valor é um inteiro em centavos.**
- Repete sozinho só o que não corre o risco de cobrar duas vezes.
- A chave da API não aparece em mensagens de exceção.
- Laravel é opcional.

> Tudo aqui foi testado com HTTP simulado, a partir da documentação. Nada foi testado ainda contra a API real: comece pelo Modo Teste.

## Instalação

O pacote ainda não está no Packagist. Aponte o Composer para o repositório no GitHub:

```bash
composer config repositories.abacatepay vcs https://github.com/OlverTech/abacatepay-php
composer require olvertech/abacatepay-php:dev-main
```

O repositório é privado, então o Composer precisa de um token do GitHub com leitura nele. No servidor, na CI ou no Docker, passe o token pela variável `COMPOSER_AUTH` e nunca o grave no repositório:

```bash
export COMPOSER_AUTH='{"github-oauth":{"github.com":"SEU_TOKEN"}}'
```

Ainda não há versão marcada. O `composer.lock` guarda o commit exato instalado, então nada muda até você rodar `composer update`.

## Começo rápido

```php
use OlverTech\AbacatePay\AbacatePay;
use OlverTech\AbacatePay\Request\CreatePixCharge;

$abacatePay = new AbacatePay($apiKey);

$charge = $abacatePay->transparents->create(new CreatePixCharge(
    amount: 4990, // R$ 49,90
    externalId: 'pedido-123',
));

echo $charge->brCode;       // copia e cola
echo $charge->brCodeBase64; // imagem do QR code
```

A chave define o ambiente: `abc_dev_...` é o Modo Teste e `abc_prod_...` é produção. A URL é a mesma.

Para mudar os tempos limite ou as repetições:

```php
use OlverTech\AbacatePay\AbacatePay;
use OlverTech\AbacatePay\Config;

$abacatePay = new AbacatePay(new Config($apiKey, timeout: 15, connectTimeout: 5, maxRetries: 1));
```

## Recursos

| Propriedade | O que faz |
| --- | --- |
| `customers` | criar, buscar, listar e excluir clientes |
| `products` | criar, buscar, listar e excluir produtos |
| `coupons` | criar, buscar, listar, ativar/desativar e excluir cupons |
| `checkouts` | página de pagamento da AbacatePay: criar, buscar, listar, reembolsar e excluir |
| `paymentLinks` | links que aceitam vários pagamentos |
| `transparents` | Pix, boleto e cartão no próprio site: criar, simular valores, buscar, conferir, listar, simular pagamento e reembolsar |
| `subscriptions` | assinaturas, troca de plano, uso adicional e os checkouts de assinatura |
| `customerPortal` | link do portal do cliente |
| `payouts` | saques para a própria conta |
| `pix` | envio de Pix para terceiros |
| `subAccounts` | subcontas para split e o saque delas |
| `bankStatement` | extrato |
| `stores` | dados e saldo da loja |
| `webhooks` | cadastro de webhooks |
| `disputes` | disputas e envio de evidências |
| `publicMrr($token)` | métricas públicas de receita |

Um campo que a API não mandou vem como `null`. O mesmo vale para uma situação que o SDK ainda não conhece: o valor original continua em `$objeto->raw`.

### Clientes

```php
use OlverTech\AbacatePay\Request\CreateCustomer;

$customer = $abacatePay->customers->create(new CreateCustomer(
    email: 'cliente@exemplo.com',
    name: 'Maria Silva',
    taxId: '529.982.247-25',
));

$abacatePay->customers->get(email: 'cliente@exemplo.com');
$abacatePay->customers->delete($customer->id);
```

Criar um cliente com CPF/CNPJ, e-mail ou celular já cadastrado atualiza o existente.

### Produtos e cupons

```php
use OlverTech\AbacatePay\Enum\BillingCycle;
use OlverTech\AbacatePay\Enum\DiscountKind;
use OlverTech\AbacatePay\Request\CreateCoupon;
use OlverTech\AbacatePay\Request\CreateProduct;

$plan = $abacatePay->products->create(new CreateProduct(
    externalId: 'plano-mensal',
    name: 'Plano Mensal',
    price: 4990,
    cycle: BillingCycle::Monthly, // sem ciclo, o produto é avulso
));

$abacatePay->coupons->create(new CreateCoupon('NATAL20', DiscountKind::Percentage, 20, maxRedeems: 50));
```

### Checkout e link de pagamento

```php
use OlverTech\AbacatePay\Enum\PaymentMethod;
use OlverTech\AbacatePay\Request\CardSettings;
use OlverTech\AbacatePay\Request\CheckoutItem;
use OlverTech\AbacatePay\Request\CreateCheckout;
use OlverTech\AbacatePay\Request\CreatePaymentLink;

$checkout = $abacatePay->checkouts->create(new CreateCheckout(
    items: [new CheckoutItem('prod_abc123', quantity: 2)],
    methods: [PaymentMethod::Pix, PaymentMethod::Card],
    externalId: 'pedido-123',
    completionUrl: 'https://meusite.com/obrigado',
    card: new CardSettings(maxInstallments: 3),
));

echo $checkout->url; // mande o cliente para cá

$abacatePay->checkouts->refund($checkout->id, reason: 'Desistência');

$abacatePay->paymentLinks->create(new CreatePaymentLink([new CheckoutItem('prod_abc123')]));
```

### Pix, boleto e cartão no próprio site

```php
use OlverTech\AbacatePay\Enum\ChargeStatus;
use OlverTech\AbacatePay\Request\ChargeCustomer;
use OlverTech\AbacatePay\Request\CreateBoletoCharge;
use OlverTech\AbacatePay\Request\CreateCardCharge;
use OlverTech\AbacatePay\Request\CreatePixCharge;
use OlverTech\AbacatePay\Request\Split;

$pix = $abacatePay->transparents->create(new CreatePixCharge(
    amount: 10000,
    externalId: 'pedido-123',
    expiresIn: 3600,
    splits: [new Split('sacc_abc123', 7000)],
));

$paid = $abacatePay->transparents->check($pix->id)->status === ChargeStatus::Paid;

$abacatePay->transparents->simulatePayment($pix->id); // só no Modo Teste

$customer = new ChargeCustomer('Maria Silva', '529.982.247-25', 'cliente@exemplo.com', '(11) 99999-9999');

$boleto = $abacatePay->transparents->create(new CreateBoletoCharge(
    amount: 5000,
    customer: $customer,
    dueDate: new DateTimeImmutable('+5 days'),
));

$quote = $abacatePay->transparents->quote(30000, coupon: 'BEMVINDO10'); // parcelas e desconto, sem cobrar

$card = $abacatePay->transparents->create(
    CreateCardCharge::withToken(30000, $cardToken, $customer, installmentCount: 3),
);
```

O token do cartão vem do `abacatepay.js`, no navegador. O número do cartão nunca passa pelo seu servidor nem por este SDK. Para cobrar um cartão já salvo, use `CreateCardCharge::withSavedCard()`.

### Assinaturas

```php
use OlverTech\AbacatePay\Request\CheckoutItem;
use OlverTech\AbacatePay\Request\CreateSubscription;
use OlverTech\AbacatePay\Request\PlanItem;

$checkout = $abacatePay->subscriptions->create(new CreateSubscription(
    items: [new CheckoutItem('prod_mensal')],
    externalId: 'assinatura-123',
));

echo $checkout->url; // a assinatura só existe depois que o cliente paga aqui

$subscription = $abacatePay->subscriptions->get(externalId: 'assinatura-123');

$abacatePay->subscriptions->changePlan($subscription->id, new PlanItem('prod_anual'));
$abacatePay->subscriptions->recordUsage($subscription->id, 'prod_sms', units: 10);
$abacatePay->subscriptions->cancel($subscription->id); // na hora e sem volta

$portal = $abacatePay->customerPortal->create('cust_abc123', $checkout->id);
```

O checkout (`bill_...`) e a assinatura (`subs_...`) têm ids diferentes.

### Saques, Pix para terceiros e subcontas

Estas chamadas movem dinheiro de verdade. Saques e envios de Pix não existem no Modo Teste.

```php
use OlverTech\AbacatePay\Enum\PixKeyType;
use OlverTech\AbacatePay\Request\CreatePayout;
use OlverTech\AbacatePay\Request\CreateSubAccount;
use OlverTech\AbacatePay\Request\PixKey;
use OlverTech\AbacatePay\Request\SendPix;
use OlverTech\AbacatePay\Request\WithdrawFromSubAccount;

$abacatePay->payouts->create(new CreatePayout(
    amount: 10000,
    pix: new PixKey('12345678000190', PixKeyType::Cnpj),
    externalId: 'saque-123',
));

$abacatePay->pix->send(new SendPix(
    amount: 10000,
    externalId: 'fornecedor-42',
    pix: new PixKey('contato@fornecedor.com', PixKeyType::Email),
));

$seller = $abacatePay->subAccounts->create(new CreateSubAccount('João Vendedor', '111.444.777-35'));
$abacatePay->subAccounts->withdraw(new WithdrawFromSubAccount($seller->id, 7000, 'repasse-123'));
```

### Extrato, loja e métricas

```php
$store = $abacatePay->stores->get();

foreach ($abacatePay->bankStatement->list()->all() as $entry) {
    echo $entry->id;
}

$mrr = $abacatePay->publicMrr($publicMrrToken)->mrr();
```

As métricas usam o token `mrr_...` do plugin Public MRR, não a chave da API, e sempre mostram produção.

### Disputas

```php
$contents = (string) file_get_contents('/caminho/nota.pdf');

foreach ($abacatePay->disputes->list() as $dispute) {
    $upload = $abacatePay->disputes->requestEvidenceUpload(
        $dispute->id,
        'nota.pdf',
        'application/pdf',
        strlen($contents),
    );
    $abacatePay->disputes->uploadEvidence($upload, $contents);
    $abacatePay->disputes->confirmEvidence($upload->id);
}
```

### Listagens

Toda listagem devolve uma página. O `foreach` direto percorre só ela; o `all()` busca as seguintes conforme precisa.

```php
use OlverTech\AbacatePay\Enum\CheckoutStatus;
use OlverTech\AbacatePay\Request\PageQuery;

$page = $abacatePay->checkouts->list(
    new PageQuery(limit: 50, startDate: new DateTimeImmutable('2026-12-01')),
    status: CheckoutStatus::Paid,
);

foreach ($page->all() as $checkout) {
    echo $checkout->id;
}
```

## Webhooks

Cadastre o webhook com um secret aleatório de 32 caracteres ou mais, diferente da chave da API:

```php
use OlverTech\AbacatePay\Enum\WebhookEventType;
use OlverTech\AbacatePay\Request\CreateWebhook;

$abacatePay->webhooks->create(new CreateWebhook(
    name: 'Minha loja',
    endpoint: 'https://meusite.com/webhooks/abacatepay',
    secret: $webhookSecret,
    events: [WebhookEventType::CheckoutCompleted, WebhookEventType::SubscriptionRenewed],
));
```

Ao receber, confira antes de confiar no conteúdo:

```php
use OlverTech\AbacatePay\Exception\UnexpectedResponseException;
use OlverTech\AbacatePay\Exception\WebhookVerificationException;
use OlverTech\AbacatePay\Webhook\CheckoutEvent;
use OlverTech\AbacatePay\Webhook\WebhookVerifier;

try {
    $event = (new WebhookVerifier($webhookSecret))->verify(
        rawBody: (string) file_get_contents('php://input'),
        signature: $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'] ?? null,
        receivedSecret: $_SERVER['HTTP_X_WEBHOOK_SECRET'] ?? null,
    );
} catch (WebhookVerificationException | UnexpectedResponseException) {
    http_response_code(400);
    exit;
}

if ($event instanceof CheckoutEvent) {
    echo $event->checkout->externalId;
}
```

- **O secret é obrigatório.** A assinatura usa uma chave pública, igual para todas as contas: qualquer pessoa consegue gerar uma válida. Ela só mostra que o corpo não mudou; quem prova a origem é o secret.
- Use o corpo bruto. Decodificar e codificar o JSON de novo muda os bytes e invalida a assinatura.
- Guarde `$event->id` e ignore os repetidos. As retentativas automáticas usam o mesmo id, mas um reenvio manual pelo painel vem com id novo: a sua regra precisa aguentar receber o mesmo pagamento duas vezes.
- Confira se `$event->devMode` é o ambiente esperado, para um pagamento de teste não liberar nada em produção.
- Responda 2xx em até 30 segundos e deixe o trabalho pesado numa fila. A AbacatePay tenta até 7 vezes, e uma resposta 410 desativa o webhook.
- O secret também chega na URL, em `?webhookSecret=`. Prefira o header e tire esse parâmetro dos logs do servidor.

Cada grupo de eventos tem a sua classe: `CheckoutEvent`, `TransparentEvent`, `SubscriptionEvent`, `TransactionEvent` (saques e envios) e `PixKeyEvent`. Um evento novo chega como `WebhookEvent`, com o nome em `$event->name` e o conteúdo em `$event->data`.

## Erros

Toda exceção do SDK herda de `AbacatePayException`.

| Exceção | Quando |
| --- | --- |
| `InvalidInputException` | dado inválido, recusado antes de chamar a API |
| `AuthenticationException` | chave ausente, inválida ou revogada (401) |
| `PermissionDeniedException` | a chave não tem a permissão; herda de `AuthenticationException` |
| `ValidationException` | campo ausente ou fora do formato (422) |
| `BusinessRuleException` | regra de negócio ou registro não encontrado (400); veja `isNotFound()` |
| `RateLimitException` | mais de 100 requisições por segundo (429); veja `retryAfter` |
| `ServerException` | falha na AbacatePay (5xx) |
| `NetworkException` | sem resposta: tempo esgotado, DNS, conexão |
| `UnexpectedResponseException` | resposta fora do formato documentado |
| `WebhookVerificationException` | secret ou assinatura não conferem |

As mensagens da API podem citar dados do cliente. Pense nisso antes de mandá-las para um log ou para a tela.

### Repetição automática

O SDK repete até 2 vezes, com espera crescente. O limite de requisições (429) é repetido em qualquer rota, porque a API recusa o pedido antes de processá-lo. Falha de rede e erro 5xx só são repetidos em:

- consultas;
- criação de checkout, link, assinatura, Pix e saque **com `externalId`**, envio de Pix e saque de subconta;
- criação de cliente, cupom, subconta e link do portal, e confirmação de evidência.

Nesses casos a documentação garante que o segundo pedido devolve o primeiro. **Cartão, boleto, reembolso, uso adicional e exclusões nunca são repetidos.** Se um deles terminar em `NetworkException` ou `ServerException`, a operação pode ter acontecido: confira na API antes de tentar de novo.

Mande sempre um `externalId` único por pedido.

## Laravel

O provider é registrado sozinho no Laravel 12 e 13. Preencha o `.env`:

```dotenv
ABACATEPAY_API_KEY=
ABACATEPAY_WEBHOOK_SECRET=
```

E injete `AbacatePay` ou `WebhookVerifier` onde precisar:

```php
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use OlverTech\AbacatePay\Webhook\WebhookVerifier;

final class AbacatePayWebhookController
{
    public function __invoke(Request $request, WebhookVerifier $verifier): Response
    {
        $event = $verifier->verify(
            $request->getContent(),
            $request->header(WebhookVerifier::SIGNATURE_HEADER),
            $request->header(WebhookVerifier::SECRET_HEADER),
        );

        // Guarde $event->id e mande o trabalho para uma fila.

        return response()->noContent();
    }
}
```

A rota do webhook precisa ficar fora da proteção CSRF. Para mudar tempos limite e repetições, publique a configuração:

```bash
php artisan vendor:publish --tag=abacatepay-config
```

## Outro cliente HTTP e testes

O padrão é o cURL. Para usar um cliente PSR-18, como o Guzzle:

```php
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use OlverTech\AbacatePay\AbacatePay;
use OlverTech\AbacatePay\Http\Psr18Transport;

$factory = new HttpFactory();
$abacatePay = new AbacatePay($apiKey, new Psr18Transport(new Client(['timeout' => 15]), $factory, $factory));
```

Nos testes da sua aplicação, use o `FakeTransport`. No Laravel, registre-o no container como `Transport`.

```php
use OlverTech\AbacatePay\AbacatePay;
use OlverTech\AbacatePay\Testing\FakeTransport;

$transport = new FakeTransport(FakeTransport::success(['id' => 'bill_1', 'status' => 'PAID']));
$abacatePay = new AbacatePay('abc_dev_teste', $transport);

$abacatePay->checkouts->get('bill_1');

echo $transport->requests[0]->url;
```

## Dúvidas e lacunas da documentação

O SDK cobre todas as rotas do OpenAPI oficial, lido em 26/12/2026. A documentação se contradiz em alguns pontos, que ainda precisam ser confirmados com a API real ou com o suporte.

**Rotas**

- `/pix/list`: a página diz que lista e pagina; o OpenAPI exige `id`. O SDK aceita os dois usos.
- `/pix/get`: o OpenAPI marca `id` como obrigatório, mas o texto aceita `externalId`.
- `/stores/list`, `/checkouts/delete`, `/payment-links/delete` e `/transparents/get` não têm página própria.
- `/transparents/quote` não aparece na tabela de permissões.

**Situações e valores**

- Cupom desativado: `DISABLED` nas páginas, `INACTIVE` e `EXPIRED` no OpenAPI.
- Produto excluído: `ARCHIVED` nas páginas, `INACTIVE` no OpenAPI.
- `UNDER_DISPUTE`, `ACTIVE` (links), `APPLE_PAY` e `GOOGLE_PAY` só aparecem nas páginas.
- As situações de reembolso, além de `COMPLETE`, não são listadas.
- Registro não encontrado: 400 na introdução, 404 no OpenAPI. `isNotFound()` trata os dois.

**Campos**

- Assinatura: o OpenAPI diz um único item e só cartão; as páginas, mais novas, aceitam vários produtos e Pix Automático. O SDK segue as páginas.
- O OpenAPI lista multa, juros e vencimento na assinatura, e cliente e upsell no link de pagamento, mas o texto diz que não são aceitos. O SDK não os envia.
- Produto: o OpenAPI tem `image` e `imageUrl` na criação. O SDK envia `imageUrl`.
- Boleto: `barCode` é a linha digitável no OpenAPI e o código de barras na página, que põe a linha em `identificationNumber`.
- Descrição da cobrança: limite de 140 caracteres na página do Pix e de 500 no OpenAPI. O SDK não corta nem recusa.
- Não está documentado se `externalId` evita boleto repetido. O SDK supõe que não.

**Webhooks**

- `subscription.payment_failed` e `subscription.plan_changed` não estão no OpenAPI.
- `checkout.lost` e `transparent.lost` não têm exemplo de conteúdo. O SDK supõe o mesmo formato dos outros eventos do grupo.

**Fora do SDK**, por não terem rota na API: o `abacatepay.js` (roda no navegador) e o que só existe no painel, como o histórico e o reenvio de webhooks.

## Desenvolvimento

```bash
composer install
composer check
```

`composer check` roda o padrão de código (PSR-12), a análise estática no nível máximo e os testes. Sem PHP na máquina, use o Docker:

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 sh -c "composer install && composer check"
```
