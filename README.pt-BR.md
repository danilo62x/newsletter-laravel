# Newsletter & E-mail marketing / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Plataforma de newsletter em Laravel 11 + Tailwind: o site público é a própria publicação — arquivo de edições, edição com corpo em blocos e tempo de leitura, e página de assinatura por plano. A área logada traz editor de campanha com blocos, prévia desktop e celular, teste A/B de assunto e agendamento; assinantes com importação de CSV e tags em lote; segmentos com contagem ao vivo; automações de boas-vindas com desempenho por passo; e relatórios de abertura, cliques e cancelamento. Toda taxa é derivada — campanha em rascunho mostra "—", não 0%. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Editor em blocos com prévia desktop e celular
- Teste A/B de assunto com vencedora marcada
- Segmentos com contagem ao vivo
- Automações de boas-vindas por passo
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Edição: Corpo em blocos e leitura
- Editor: Blocos, A/B e agendamento
- Assinantes: Filtros, tags e importação
- Relatórios: Abertura, cliques e cancelamento

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `editor@boletim.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/newsletter-react
- Vue 3: https://github.com/danilo62x/newsletter-vue3
- Angular 19: https://github.com/danilo62x/newsletter-angular
- HTML estático: https://github.com/danilo62x/newsletter-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
