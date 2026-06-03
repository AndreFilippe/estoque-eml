# Sistema de Gestão de Estoque (Estoque EML)

Um sistema robusto de gestão de estoques e vendas construído em Laravel, projetado com foco em segurança (prevenção contra ataques como DDoS, XSS e Força Bruta), suporte multi-tenant para múltiplos vendedores e uma base sólida para integrações futuras (como pagamentos via PicPay).

## Requisitos

- PHP 8.3 ou superior
- Composer
- Node.js e NPM
- Banco de dados (MySQL/PostgreSQL/SQLite)

## Instalação e Configuração

O projeto possui um script facilitador no `composer` para configurar tudo automaticamente:

1. Clone o repositório:
```bash
git clone <url-do-repositorio> estoque-eml
cd estoque-eml
```

2. Execute o script de setup:
```bash
composer run setup
```
O comando acima irá instalar as dependências do PHP, criar o arquivo `.env`, gerar a chave da aplicação, rodar as migrations e instalar/compilar os assets do Node.js.

3. Configure o seu arquivo `.env` com as credenciais de banco de dados e outras variáveis de ambiente necessárias.

## Executando Localmente

Você pode iniciar os servidores de desenvolvimento com um único comando que inicializa o Laravel Sail/Serve, Vite e os Listeners de Filas:

```bash
composer run dev
```
O servidor estará rodando em [http://localhost:8000](http://localhost:8000).

## Funcionalidades Principais

- **Gestão de Estoque:** Controle detalhado de entradas e saídas de produtos.
- **Multi-tenancy:** Isolamento de informações e permissões para diferentes vendedores/filiais.
- **Auditoria:** Registro de alterações nos modelos do sistema através do pacote `owen-it/laravel-auditing`.
- **Segurança Reforçada:** Proteções implementadas contra ameaças comuns e controle rigoroso de acessos.

## Licença

Este projeto está licenciado sob a licença [MIT](https://opensource.org/licenses/MIT).
