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
| 2 | Seleção de matchup | `matchup.php` | Tela de *draft*: grade de campeões com busca e filtro por rota no centro, seu campeão no painel azul e o oponente no vermelho. |
| 3 | Comparativo de matchup | `comparativo.php?campeao=Ahri&oponente=Zed` | Win rate, itens mais construídos e de maior vitória, dicas de rota, dificuldade e habilidades/recargas lado a lado. |
| 4 | Campeões | `campeoes.php` | Catálogo em grade com filtro por rota, classe e nome. |
| 5 | Perfil do campeão | `campeao.php?id=Ahri` | Habilidades completas, recargas, build padrão, melhores e piores matchups com link para o comparativo. |
| 6 | Guias | `guias.php` e `guia.php?slug=...` | Lista de artigos de fundamentos e página de leitura de cada guia. |
| 7 | Sobre e contato | `sobre.php` | Equipe, créditos das fontes e formulário de contato (nome, telefone, e-mail e mensagem). |
| – | Painel administrativo | `admin/` | Login com MySQL, painel com o usuário logado e CRUD de usuários com foto (Etapas 2 e 3). |

## Tecnologias

- **PHP 8** + **MySQL/MariaDB** rodando no **XAMPP** (Apache + MySQL)
- HTML5, CSS3 e JavaScript puro (sem frameworks)
- Imagens e dados dos campeões e itens: **Data Dragon** da Riot Games (CDN oficial)

## Como rodar no XAMPP

1. Instale o [XAMPP](https://www.apachefriends.org/) (PHP 8.2).
2. Clone o repositório dentro do `htdocs`:

   ```
   git clone https://github.com/Vertuuu/duelo-de-rota.git C:\xampp\htdocs\duelo-de-rota
   ```

3. Abra o **XAMPP Control Panel** (`C:\xampp\xampp-control.exe`) e clique em **Start** no **Apache**
   (e no **MySQL**, a partir da Etapa 2).
4. Acesse <http://localhost/duelo-de-rota/>.
5. Em <http://localhost/phpmyadmin>, importe `database/schema.sql`. Ele cria o banco `duelo_de_rota`
   e o primeiro usuário do painel.
6. Entre no painel em <http://localhost/duelo-de-rota/admin/login.php> com
   **admin@dueloderota.com** / **admin123** (troque a senha em *Editar meu perfil*).

Se o seu MySQL não usa o padrão do XAMPP (root sem senha), copie `includes/config.local.example.php`
para `includes/config.local.php` e ajuste. Esse arquivo fica fora do git.

Os links internos se ajustam sozinhos à subpasta do `htdocs` (constante `BASE_URL` em `includes/config.php`),
então o projeto funciona mesmo se a pasta for renomeada. As imagens de campeões e itens vêm do CDN da Riot,
então é preciso estar conectado à internet para vê-las.

**Problemas comuns**

- *O Apache não fica verde no painel:* outro programa está usando a porta 80 (Skype, IIS, outro servidor).
  Feche esse programa ou troque a porta em `C:\xampp\apache\conf\httpd.conf` (`Listen 80`).
- *Abre a página do XAMPP em vez do site:* confira se o endereço termina em `/duelo-de-rota/`.
- *Mudei o CSS e nada aconteceu:* salve o arquivo e recarregue a página. Os arquivos de `assets/` já levam
  `?v=` com a data de modificação, então o navegador baixa a versão nova sozinho.

## Como usar o site

**Comparar dois campeões (a função principal)**

1. Na Home, clique em **Comparar dois campeões**, ou use **Matchups** no menu.
2. Se quiser, escolha a **rota** (Topo, Selva, Meio, Atirador ou Suporte). A grade mostra só os campeões daquela rota. A busca filtra pelo nome.
3. Clique no campeão da grade: ele vai para o **painel azul** (seu campeão) e a vez passa para o **painel vermelho** (oponente). Clique em um painel para trocar a escolha daquele lado. **Aleatório** sorteia entre os campeões visíveis.
4. Clique em **Ver comparativo**. A página mostra:
   - a **taxa de vitória** do seu campeão contra o oponente, o número de partidas e a dificuldade da matchup;
   - os **itens mais construídos** e os **itens com melhor taxa de vitória** naquele confronto;
   - **dicas para a fase de rota**;
   - as **habilidades e recargas** dos dois lado a lado.
5. **Inverter os lados** mostra a mesma matchup do ponto de vista do oponente. **Trocar campeões** volta à seleção.

Também dá para abrir um comparativo direto pelo endereço:
`comparativo.php?campeao=Ahri&oponente=Zed&rota=meio` (use o id do campeão, como `LeeSin`).

**Consultar um campeão**

1. Em **Campeões**, filtre por **rota**, **classe** ou digite parte do **nome**.
2. Clique no campeão para abrir o perfil: quem é, como jogar, habilidades completas com recarga por nível,
   build padrão e as matchups em que ele **vai melhor** e **sofre mais**.
3. Clique em uma dessas matchups para ir direto ao comparativo, ou em **Comparar com um oponente** para
   abrir a seleção com o campeão já escolhido.

**Ler os guias**

Em **Guias**, clique em um artigo para ler. A Home mostra os três primeiros.

**Falar com a equipe**

Em **Sobre e contato**, preencha nome, telefone com DDD, e-mail e mensagem e clique em **Enviar mensagem**.
Se algum campo estiver errado, ele fica marcado com a explicação. Nesta etapa a mensagem é só validada;
a partir da Etapa 4 ela fica gravada no banco e aparece no painel.

**Área restrita**

O link **Área restrita** no rodapé leva ao login do painel (`admin/login.php`). Nesta etapa só o layout
está pronto; o login com o banco chega na Etapa 2.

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
│   ├── draft-lado.php         Painel de um lado do draft (arte e nome do campeão escolhido)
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
