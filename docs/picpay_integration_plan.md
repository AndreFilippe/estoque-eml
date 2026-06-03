# Integração de Pagamento PicPay no Módulo de Vendas

Este plano detalha como integraremos a API do PicPay para geração de links de pagamento e QR Codes diretamente no PDV (Módulo de Vendas), com confirmação automática via Webhook e polling no Frontend.

## User Review Required

> [!IMPORTANT]
> **Credenciais do PicPay:** Precisaremos das credenciais oficiais (PicPay Token e Seller Token) no arquivo `.env` para que a integração funcione em ambiente de produção. Para testes, o PicPay pode fornecer um ambiente sandbox, ou podemos mockar o retorno caso você ainda não tenha os tokens em mãos.

> [!WARNING]
> **Exposição do Webhook:** Para que o PicPay consiga notificar o seu sistema sobre a confirmação de um pagamento, a aplicação precisa estar acessível publicamente na internet. Durante o desenvolvimento local, você precisará usar ferramentas como o **Ngrok** ou **Cloudflare Tunnels**. 

## Open Questions

> [!NOTE]
> 1. **Reserva de Estoque:** Atualmente, a venda desconta o estoque no momento em que é criada. Para pagamentos pendentes via PicPay, manteremos esse fluxo e só devolveremos o estoque caso o pagamento expire ou seja cancelado, certo?
> 2. **Validade do QR Code:** Deseja definir um tempo máximo padrão para o cliente pagar o QR Code (ex: 5 ou 10 minutos) antes da venda expirar e ser cancelada automaticamente?

## Proposed Changes

### Database

#### [NEW] Migration: `add_picpay_fields_to_sales_table`
Adicionar os seguintes campos na tabela `sales`:
- `payment_method` (enum/string: `cash`, `picpay`) com default `cash`.
- `payment_status` (enum/string: `paid`, `pending`, `failed`, `expired`) com default `paid`.
- `picpay_reference_id` (string, nullable) - ID único para o PicPay.
- `picpay_payment_url` (string, nullable) - Link de pagamento devolvido pela API.
- `picpay_qr_code_base64` (text, nullable) - Imagem do QR Code.
- `picpay_expires_at` (datetime, nullable) - Prazo de expiração do QR Code.

### Application Core

#### [NEW] `app/Services/PicPayService.php`
Criar serviço que lidará com a comunicação HTTP (Guzzle/Http Facade) com a API Ecommerce do PicPay.
- Função `createPayment(Sale $sale)` que faz o POST para a API do PicPay e salva o retorno.
- Função `checkStatus($referenceId)` que consulta manualmente o status de um pagamento na API.

#### [MODIFY] `app/Models/Sale.php`
Adicionar os novos campos no array `$fillable`.

#### [MODIFY] `app/Http/Requests/SaleRequest.php`
Permitir a validação do campo `payment_method` no momento da criação da venda.

#### [MODIFY] `app/Services/SaleService.php`
Atualizar o `processSale` para que, ao receber o método de pagamento `picpay`, defina o status como `pending_payment` em vez de confirmar imediatamente no caixa (`cashService->updateExpectedBalance`).

#### [MODIFY] `app/Http/Controllers/SaleController.php`
No método `store`, se o método de pagamento for PicPay, em vez de redirecionar para a index de vendas com sucesso, redirecionar para uma nova view de **Checkout/Pagamento**, passando a venda em andamento. Adicionar um novo endpoint para que o frontend consulte o status da venda em tempo real (`polling`).

### Frontend

#### [MODIFY] `resources/views/sales/create.blade.php`
Adicionar um seletor (Radio/Select) para o "Método de Pagamento" (Dinheiro / PicPay).

#### [NEW] `resources/views/sales/payment.blade.php`
Uma tela dedicada mostrando o Resumo da Venda, o QR Code em tela e o Link de Pagamento. Esta tela utilizará JavaScript para fazer polling a cada 3-5 segundos, aguardando a confirmação do webhook no backend. Quando pago, exibe um alerta de sucesso e redireciona.

### Webhooks e Rotas

#### [MODIFY] `routes/web.php` e `routes/api.php`
- Web: Adicionar rota para a tela de `sales.payment` e consulta de status (`sales.check-status`).
- API: Adicionar a rota de Webhook pública POST `/api/webhooks/picpay`. 

#### [NEW] `app/Http/Controllers/Api/PicPayWebhookController.php`
Endpoint oficial que o PicPay chamará para notificar alterações de status do pedido. Se pago, finalizamos a venda e atualizamos o saldo do Caixa.

## Verification Plan

### Automated Tests
- Criar mocks de resposta HTTP para simular a criação com sucesso de um pagamento no PicPay.
- Simular o recebimento de um Webhook com status de pago para confirmar que a venda é atualizada corretamente e o caixa recebe o saldo.

### Manual Verification
- Iniciar uma venda no sistema com método "PicPay".
- Verificar se a tela redireciona corretamente e exibe o QR Code.
- Utilizar Ngrok e simular uma notificação cURL disparando o webhook para verificar o redirecionamento automático do frontend de volta à tela de sucesso.
