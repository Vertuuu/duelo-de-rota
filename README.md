# Duelo de Rota

Trabalho de conclusão da disciplina de **Programação para Web**.
Integrantes: **Éverton** e **Lorenzo Maciel Cardoso**.

## Proposta

Decidimos fazer um site dentro de um hobby em comum: o jogo **League of Legends**. No jogo, as lutas
acontecem entre diferentes combinações de personagens (campeões), e cada jogador compra itens para
se fortalecer nessas lutas.

O site permite ao usuário:

- ver a **porcentagem de vitória** de um campeão contra outro campeão específico (a *matchup*);
- ver os **itens mais construídos** naquela matchup e os **itens com melhor taxa de vitória** naquele contexto;
- consultar **informações de cada campeão**: habilidades, nomes, recargas, como jogar e outras informações do jogo;
- ler **guias** com fundamentos do jogo.

**Inspiração principal:** [courtesy.com.br](https://courtesy.com.br).
**Outras referências:** [Mobalytics](https://mobalytics.gg/lol), [Shyv](https://shyv.net/stats) e [OP.GG](https://op.gg/).

## Páginas

| # | Página | Arquivo | O que tem |
|---|--------|---------|-----------|
| 1 | Home | `index.php` | Vitrine: patch atual, matchups em destaque, chamada para a seleção e para os guias. |
| 2 | Seleção de matchup | `matchup.php` | Dois seletores (seu campeão x oponente), filtro opcional por rota e botão para o comparativo. |
| 3 | Comparativo de matchup | `comparativo.php?campeao=Ahri&oponente=Zed` | Win rate, itens mais construídos e de maior vitória, dicas de rota, dificuldade e habilidades/recargas lado a lado. |
| 4 | Campeões | `campeoes.php` | Catálogo em grade com filtro por rota, classe e nome. |
| 5 | Perfil do campeão | `campeao.php?id=Ahri` | Habilidades completas, recargas, build padrão, melhores e piores matchups com link para o comparativo. |
| 6 | Guias | `guias.php` e `guia.php?slug=...` | Lista de artigos de fundamentos e página de leitura de cada guia. |
| 7 | Sobre e contato | `sobre.php` | Equipe, créditos das fontes e formulário de contato (nome, telefone, e-mail e mensagem). |
| – | Login do painel | `admin/login.php` | Layout da tela de login (lógica na Etapa 2). |

## Tecnologias

- **PHP 8** + **MySQL/MariaDB** rodando no **XAMPP** (Apache + MySQL)
- HTML5, CSS3 e JavaScript puro (sem frameworks)
- Imagens e dados dos campeões e itens: **Data Dragon** da Riot Games (CDN oficial)

## Como rodar no XAMPP

1. Copie a pasta `duelo-de-rota` para `C:\xampp\htdocs\`.
2. Abra o **XAMPP Control Panel** e inicie o **Apache** (e o **MySQL**, a partir da Etapa 2).
3. Acesse <http://localhost/duelo-de-rota/>.
4. (Etapa 2 em diante) Em <http://localhost/phpmyadmin>, importe `database/schema.sql`.

Os links internos se ajustam sozinhos à subpasta do `htdocs` (constante `BASE_URL` em `includes/config.php`),
então o projeto funciona mesmo se a pasta for renomeada.

## Estrutura de pastas

```
duelo-de-rota/
├── index.php              Home
├── matchup.php            Seleção de matchup
├── comparativo.php        Comparativo (recebe ?campeao=&oponente=&rota=)
├── campeoes.php           Catálogo
├── campeao.php            Perfil (recebe ?id=)
├── guias.php              Lista de guias
├── guia.php               Leitura de um guia (recebe ?slug=)
├── sobre.php              Sobre + formulário de contato
│
├── includes/              Partes fixas do layout (require)
│   ├── config.php         Nome do site, patch, dados do banco, BASE_URL
│   ├── funcoes.php        Funções auxiliares e acesso aos dados
│   ├── head.php           <!DOCTYPE>, <head>, CSS e abertura do <body>
│   ├── header.php         Cabeçalho e menu principal
│   └── footer.php         Rodapé, scripts e fechamento do HTML
│
├── components/            Trechos reaproveitados em várias páginas (include)
│   ├── cabecalho-pagina.php   Faixa de título das páginas internas
│   ├── card-campeao.php       Card do catálogo
│   ├── card-matchup.php       Card de matchup (Home)
│   ├── card-guia.php          Card de guia (Home e Guias)
│   ├── seletor-campeao.php    Campo de escolha de campeão com retrato
│   ├── habilidades.php        Passiva + Q/W/E/R com recargas (Perfil e Comparativo)
│   ├── lista-itens.php        Lista de itens com porcentagem (Comparativo)
│   └── dificuldade.php        Indicador de dificuldade de 1 a 3
│
├── data/                  Dados de exemplo (viram tabelas do MySQL na Etapa 4)
│   ├── campeoes.php
│   ├── itens.php
│   ├── matchups.php
│   └── guias.php
│
├── admin/                 Área administrativa (Etapas 2 a 4)
│   └── login.php
│
├── assets/
│   ├── css/style.css      Estilo do site
│   ├── css/admin.css      Estilo do login/painel
│   ├── js/main.js         Menu mobile e filtro do catálogo
│   ├── js/matchup.js      Retrato, filtro por rota e validação da seleção
│   └── img/               Ícone do site e imagem padrão
│
└── database/
    └── schema.sql         Estrutura do banco (usuarios, mensagens, guias, campeoes, matchups)
```

## Como o layout foi separado (Etapa 1)

Toda página segue o mesmo esqueleto:

```php
<?php
require_once __DIR__ . '/includes/config.php';   // configurações e funções

$pagina = 'campeoes';     // marca o item ativo do menu
$titulo = 'Campeões';     // título da aba

require RAIZ . '/includes/head.php';     // <head>
require RAIZ . '/includes/header.php';   // cabeçalho + menu
?>

    ... conteúdo exclusivo da página ...

<?php require RAIZ . '/includes/footer.php'; ?>
```

- **`includes/`** guarda o que aparece em todas as páginas. Mudar o menu, o rodapé ou o patch atual
  é feito em um único arquivo e vale para o site todo.
- **`components/`** guarda blocos que se repetem em páginas diferentes. Eles são incluídos pela função
  `componente('nome', [variáveis])`, que faz o `include` do arquivo passando as variáveis.
  Ex.: o mesmo `habilidades.php` monta a lista completa no Perfil e a versão compacta no Comparativo.
- **`data/`** separa o conteúdo do HTML. Hoje são arrays PHP; nas próximas etapas as funções de
  `funcoes.php` (`campeoes()`, `guias()`, ...) passam a consultar o MySQL sem mudar as páginas.

## Cronograma

| Data | Entrega | Situação |
|------|---------|----------|
| 22/11 | Etapa 1: layout em PHP com `require`/`include` | Esta entrega |
| 27/11 | Etapas 2 e 3: login com MySQL, painel e CRUD de usuários com foto | A fazer |
| 04/12 | Etapa 4 e entrega final: 3+ conteúdos editáveis pelo painel e mensagens do contato no painel | A fazer |

### Próximas etapas (planejado)

- **Etapa 2:** `includes/conexao.php` (PDO), login em `admin/login.php` validando `usuarios`,
  sessão protegendo `admin/`, painel mostrando nome e e-mail do usuário logado.
- **Etapa 3:** `admin/usuarios.php` com listar, inserir, editar, excluir e upload de foto (`uploads/usuarios/`).
- **Etapa 4:** CRUD de guias, matchups em destaque e dicas de matchup pelo painel; mensagens do
  formulário gravadas em `mensagens` e listadas em `admin/mensagens.php`.

## Observações

- As **taxas de vitória e porcentagens de itens são simuladas** nesta etapa (geradas de forma fixa para
  cada par de campeões). Nomes, títulos, habilidades e recargas são reais, do Data Dragon (`pt_BR`).
- Duelo de Rota não é endossado pela Riot Games. League of Legends e as imagens de campeões e itens
  são marcas da Riot Games, Inc.
