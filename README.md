# Sweet Wine

O **Sweet Wine** é uma aplicação web feita em Laravel para organizar informações relacionadas a vinhos, adegas, fornecedores e categorias. A aplicação permite cadastrar, consultar, pesquisar, editar e remover registros de forma segura, mantendo os dados organizados em um banco relacional.

O projeto foi desenvolvido como trabalho acadêmico e segue o padrão **MVC**:

- **Model** representa as tabelas e os relacionamentos.
- **View** apresenta os formulários e as tabelas ao usuário.
- **Controller** recebe as requisições HTTP, valida os dados e coordena as operações.

## Finalidade da aplicação

A finalidade do sistema é centralizar o controle de uma adega digital. Entre os recursos implementados estão o cadastro de vinhos, categorias, tipos de vinho e países, além da associação de vinhos com fornecedores e tipos.

O conteúdo foi pensado para duas pessoas:

- usuários do sistema, que podem pesquisar e administrar os registros;
- desenvolvedores, que podem entender e evoluir o projeto sem quebrar a estrutura existente.

## Tecnologias utilizadas

- PHP 8.4.
- Laravel 13.
- Livewire 4 e componentes Flux.
- Blade.
- Tailwind CSS 4.
- Vite.
- SQLite em ambiente local.
- Pest para testes automatizados.
- SweetAlert2 para confirmações e mensagens.

## Como o sistema funciona

1. O usuário entra na aplicação pela página inicial.
2. O usuário realiza cadastro ou login.
3. Após autenticar e verificar o endereço de e-mail, o usuário acessa o dashboard.
4. A barra lateral permite navegar entre:
   - dashboard;
   - vinhos;
   - categorias;
   - países;
   - tipos de vinho.
5. Cada cadastro oferece listagem, pesquisa, criação, consulta, edição e exclusão.
6. Os dados são validados pelo controller antes de serem gravados.
7. Eloquent grava e consulta os dados utilizando os Models.
8. Blade renderiza os formulários e as tabelas.
9. Exclusões pedem confirmação antes de remover o registro.

## Principais funcionalidades

### Autenticação

O Laravel Fortify cuida do cadastro, login, recuperação de senha, confirmação de senha, perfil e recursos de segurança. O usuário autenticado precisa ter o e-mail verificado para acessar os cadastros e o dashboard.

### Dashboard

O dashboard apresenta cards com o número de vinhos, categorias, países e tipos de vinho cadastrados.

### CRUD de categorias

O cadastro de categorias é um CRUD básico, pois não possui chave estrangeira. Cada categoria possui nome e descrição.

### CRUD de países

O cadastro de países também é básico. Possui sigla, nome, quantidade de estados e descrição.

### CRUD de tipos de vinho

Este cadastro básico organiza os tipos encontrados no catálogo, como tinto seco, branco suave e espumante.

### CRUD de vinhos com relacionamentos

O cadastro de vinhos possui chave estrangeira para fornecedor e tipo de vinho. Também registra nome, nacionalidade, data de fabricação e data de validade.

Ao cadastrar ou editar um vinho, o usuário seleciona um fornecedor e um tipo existentes. Isso evita valores desconectados e mantém o relacionamento coerente.

### Pesquisa e paginação

As listagens recebem o parâmetro `pesquisa` enviado pelo formulário. Os controllers procuram parte do texto nos campos definidos e retornam os resultados paginados em blocos de dez registros.

### Seeders

O `DatabaseSeeder` cria dados iniciais para facilitar a execução e demonstração da aplicação. Também cria uma tabela de usuários fictícios, um país, estado, cidade, fornecedor, categorias, tipos e vinhos.

### Mensagens SweetAlert

Após cadastrar, alterar ou excluir um registro, o sistema guarda uma mensagem na sessão. A aplicação exibe essa mensagem em uma janela SweetAlert. Antes da exclusão, uma segunda janela pede confirmação ao usuário.

## Estrutura do projeto

### `app/`

Contém o código PHP da aplicação.

- `app/Http/Controllers/` contém os controllers responsáveis pelas requisições.
- `app/Http/Controllers/CategoriaController.php` controla o CRUD de categorias.
- `app/Http/Controllers/PaisController.php` controla o CRUD de países.
- `app/Http/Controllers/TipoVinhoController.php` controla o CRUD de tipos de vinho.
- `app/Http/Controllers/VinhoController.php` controla o CRUD de vinhos e pesquisa.
- `app/Http/Controllers/UsuarioController.php` contém mecanismos auxiliares relacionados ao usuário.
- `app/Http/Controllers/Auth/` contém os controllers de autenticação herdados pelo Laravel.
- `app/Models/` contém os Models Eloquent.
- `Categoria`, `Pais`, `TipoVinho`, `Fornecedor` e `Vinho` representam suas respectivas tabelas.
- `Vinho` declara os relacionamentos `fornecedor()` e `tipoVinho()`.
- `app/Actions/` contém ações de cadastro e redefinição de senha.
- `app/Providers/` registra configurações e integrações da aplicação.
- `app/Livewire/` contém componentes Livewire utilizados pelo layout e pela autenticação.

### `routes/`

- `routes/web.php` registra as rotas públicas e protegidas da aplicação.
- `routes/settings.php` registra as páginas de configurações.
- `routes/console.php` registra comandos executados pelo console.

Os cadastros utilizam rotas do tipo `resource`, que normalmente incluem `index`, `create`, `store`, `show`, `edit`, `update` e `destroy`.

### `database/`

- `database/migrations/` cria e altera as tabelas.
- `database/factories/` cria dados usados em testes.
- `database/seeders/` cria dados iniciais.
- `database/database.sqlite` é o banco usado localmente.

As principais relações existentes são:

- fornecedor possui vários vinhos;
- tipo de vinho possui vários vinhos;
- vinho pertence a um fornecedor;
- vinho pertence a um tipo;
- cidade pertence a um estado;
- estado pertence ao país;
- cliente pertence a uma cidade;
- fornecedor pertence a uma cidade;
- pedido pertence a um vinho e a um usuário.

### `resources/views/`

Contém os arquivos Blade exibidos ao usuário.

- `dashboard.blade.php` apresenta os cards.
- `layouts/` contém layouts da aplicação.
- `categorias/` contém telas de listagem, criação, edição, detalhes e formulário.
- `paises/` contém telas do cadastro de países.
- `tipos-vinho/` contém telas do cadastro de tipos.
- `vinhos/` contém telas de vinhos e seus campos de relacionamento.
- `auth/` e `pages/auth/` contêm telas de autenticação.
- `components/` contém componentes reutilizáveis.
- `partials/` contém fragmentos compartilhados.

### `resources/css/` e `resources/js/`

- `resources/css/app.css` contém estilos carregados pelo Vite.
- `resources/js/app.js` inicializa os scripts do frontend.
- `resources/sass/` contém estilos Sass existentes no projeto.

### `tests/`

- `tests/Feature/` contém testes HTTP da aplicação.
- `CategoriaCrudTest.php` testa cadastro, validação e pesquisa de categorias.
- `VinhoCrudTest.php` testa o acesso à listagem de vinhos.
- `DashboardTest.php` testa acesso autenticado e redirecionamento de visitante.
- `tests/Feature/Auth/` testa os fluxos de login, cadastro e recuperação de senha.

### Outros diretórios importantes

- `public/` contém arquivos acessíveis pelo navegador e os assets construídos.
- `config/` contém configurações do Laravel e dos pacotes.
- `storage/` guarda arquivos gerados, cache, logs e views compiladas.
- `bootstrap/` inicia o Laravel.
- `docs/` contém os requisitos do trabalho.
- `composer.json` declara dependências PHP.
- `package.json` declara dependências JavaScript.

## Instalação local

Na primeira execução:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Se o banco já estiver configurado e a intenção for apenas aplicar novas migrations:

```bash
php artisan migrate
php artisan db:seed
npm run build
```

A aplicação pode ser aberta no endereço exibido pelo `php artisan serve`, normalmente `http://127.0.0.1:8000`.

## Relatório da padronização visual final

Nesta última etapa, o frontend foi padronizado para seguir a aparência da página `welcome.blade.php`, que é a página criada originalmente com Bootstrap. A principal referência visual passou a ser o vinho escuro `#4b042d`, usado como fundo principal da aplicação.

### O que foi alterado

- o layout interno recebeu uma navbar responsiva feita com classes Bootstrap;
- o dashboard passou a usar cards Bootstrap;
- as listagens passaram a usar cards, formulários, alertas e tabelas Bootstrap;
- os formulários de criação e edição passaram a usar `form-control`, `form-select`, `form-label`, `row`, `col-*` e `card`;
- a tela de login foi redesenhada com duas áreas: uma lateral com o tema do Sweet Wine e outra com o formulário;
- os botões principais receberam a cor `#810a64`, com uma versão mais escura ao passar o mouse;
- a barra lateral baseada em Tailwind e Flux foi substituída pelo modelo responsivo do Bootstrap no layout principal;
- o CSS passou a ser carregado pelo Sass original em `resources/sass/app.scss`;
- a página inicial `/` passou a redirecionar automaticamente para `/login`;
- os testes antigos foram ajustados para esperar o redirecionamento da página inicial.

### Como as alterações foram feitas

O projeto já utilizava Bootstrap no arquivo [welcome.blade.php](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/views/welcome.blade.php) e no SCSS em [app.scss](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/sass/app.scss). Por isso, o frontend foi reconstruído usando essa biblioteca existente, em vez de misturar outros padrões visuais.

As cores foram centralizadas em classes CSS utilizadas pelas views:

- `.sweet-wine-app`: aplica o fundo vinho `#4b042d` nas telas internas;
- `.sweet-wine-navbar`: aplica o vinho mais escuro `#290122` na barra superior;
- `.sweet-wine-login`: aplica o fundo da tela de login;
- `.sweet-wine-login-panel`: cria o painel lateral em degradê;
- `.sweet-wine-login-card`: define o tamanho e o arredondamento do cartão de login;
- `.sweet-wine-primary`: define o botão principal em `#810a64`.

O layout foi dividido por finalidade:

- [app.blade.php](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/views/layouts/app.blade.php) monta o sistema autenticado;
- [simple.blade.php](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/views/layouts/auth/simple.blade.php) monta o layout de autenticação;
- [login.blade.php](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/views/pages/auth/login.blade.php) monta o conteúdo do formulário;
- [partials/head.blade.php](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/views/partials/head.blade.php) carrega o SCSS e o JavaScript Bootstrap;
- [web.php](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/routes/web.php) controla o redirecionamento da raiz.

O componente `<x-layouts::app>` continua sendo usado nas views internas. Ele identifica telas com conteúdo de component e monta a navbar Bootstrap. As views antigas feitas com `@extends` continuam sendo atendidas pelo ramo secundário do layout.

### Diferenças em relação à versão anterior

Na versão anterior, o sistema misturava:

- layout Tailwind com classes compactas;
- componentes Flux em várias telas;
- layout antigo do Laravel UI;
- layouts diferentes entre login e áreas internas.

Na versão atual:

- o Bootstrap é o padrão principal das interfaces;
- as telas internas apresentam cores, cards e espaçamentos iguais;
- o login deixou de parecer uma tela padrão de starter kit;
- o fundo e os botões seguem o mesmo tema da página `welcome`;
- a navegação usa uma barra responsiva que colapsa em telas menores;
- a página inicial não mostra mais uma tela intermediária e manda o usuário para o login;
- o backend, os controllers, as rotas, os Models e os CRUDs não foram substituídos; apenas os layouts e componentes visuais foram padronizados.

### Como manter o visual Bootstrap

1. Utilize classes Bootstrap em novas views:
   - `container`, `row`, `col-*`;
   - `card`, `card-header`, `card-body`;
   - `table`, `table-responsive`, `table-hover`;
   - `form-control`, `form-select`, `form-label`;
   - `btn`, `btn-primary`, `btn-outline-secondary`, `btn-danger`.
2. Mantenha as cores da aplicação em [app.scss](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/sass/app.scss).
3. Não coloque estilos grandes diretamente dentro das tags Blade. Use classes e a folha SCSS.
4. Para uma nova tela interna, utilize:

```blade
<x-layouts::app :title="__('Título da tela')">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h1 class="h4 mb-0">Título da tela</h1>
        </div>
        <div class="card-body">
            Conteúdo da tela
        </div>
    </div>
</x-layouts::app>
```

5. Para uma nova tela de autenticação, mantenha o layout em [simple.blade.php](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/views/layouts/auth/simple.blade.php) e coloque o formulário em uma view dentro de `resources/views/pages/auth/`.
6. Ao incluir um novo item no menu, adicione-o a `menuPrincipal` em [app.blade.php](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/views/layouts/app.blade.php).
7. Ao alterar o tema da página inicial, atualize primeiro [welcome.blade.php](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/views/welcome.blade.php) e depois as classes em [app.scss](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/resources/sass/app.scss).
8. Ao adicionar uma nova entrada JavaScript ou CSS ao Vite, atualize [vite.config.js](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/vite.config.js) e execute `npm run build`.

### Como manter o redirecionamento inicial

Na raiz do projeto, [web.php](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/routes/web.php) possui:

```php
Route::redirect('/', '/login')->name('inicio');
```

Não remova esse redirecionamento se a aplicação deverá iniciar sempre na tela de login. Se o sistema precisar começar em outra página no futuro, substitua o destino por uma rota existente, como `/dashboard`, mas mantenha a proteção `auth` nessa página.

### Verificação após alterações visuais

Depois de editar o frontend, execute:

```bash
npm run build
php artisan view:clear
php artisan test --compact
php artisan serve
```

Confira pelo navegador:

1. `http://127.0.0.1:8000/` deve abrir `/login`;
2. o login deve mostrar o fundo vinho e o cartão branco;
3. `/dashboard`, `/categorias`, `/vinhos`, `/paises` e `/tipos-vinho` devem manter o mesmo visual;
4. a barra superior deve colapsar corretamente em celular;
5. formulários inválidos devem continuar mostrando mensagens próximas aos campos;
6. exclusões devem continuar pedindo confirmação com SweetAlert.

Na validação concluída, a aplicação passou em **37 testes**, com **93 verificações aprovadas**.

## Como manter o projeto sem quebrar a arquitetura

### Para adicionar um novo campo

1. Crie uma migration com `php artisan make:migration`.
2. Adicione a coluna à tabela.
3. Inclua o campo em `$fillable` no Model.
4. Inclua a validação no método `validar()` do controller.
5. Inclua o campo nos formulários `create`, `edit` ou `form`.
6. Adicione-o à tabela da view `index`, caso precise aparecer na listagem.
7. Ajuste o seeder e crie um teste para o novo comportamento.

Exemplo de migration:

```bash
php artisan make:migration add_observacao_to_vinhos_table --table=vinhos
```

Não edite migrations antigas já utilizadas em produção. Crie uma migration nova para alterar a tabela.

### Para adicionar uma tabela básica sem chave estrangeira

1. Crie o Model com `php artisan make:model NomeDaEntidade`.
2. Crie a migration com `php artisan make:migration create_nome_da_tabela_table`.
3. Crie o controller com `php artisan make:controller NomeDaEntidadeController --resource`.
4. Defina a rota `Route::resource()` em `routes/web.php`.
5. Crie as views `index`, `create`, `edit`, `show` e `form`.
6. Implementar `index`, `store`, `show`, `edit`, `update` e `destroy` no controller.
7. Inclua a rota na barra lateral.
8. Crie testes Pest para cadastro, validação e pesquisa.

Nomes de domínio devem permanecer em português brasileiro, como `categoria`, `pais`, `fornecedor`, `tipoVinho` e `dataValidade`. Métodos nativos do Laravel continuam em inglês, como `index`, `store`, `paginate` e `validate`, pois são parte da API do framework.

### Para adicionar uma chave estrangeira

1. Confirme que a tabela relacionada já existe.
2. Crie uma migration separada ou inclua a coluna na migration da entidade.
3. Use `foreignId('nomeDaChaveEstrangeira')->constrained('nome_da_tabela')`.
4. Inclua o campo em `$fillable`.
5. Declare o relacionamento Eloquent no Model.
6. Valide o campo com `exists:tabela,id`.
7. Carregue os registros relacionados no método `create()` ou `edit()`.
8. Envie a coleção à view e monte o campo de seleção.
9. Use eager loading no método `index()` para evitar consultas repetidas.

Exemplo de relacionamento:

```php
public function fornecedor(): BelongsTo
{
    return $this->belongsTo(Fornecedor::class, 'codDoFornecedor');
}
```

### Para alterar uma view

Mantenha o formulário, a listagem e o método correspondente alinhados.

- `index.blade.php` é utilizado por `index()`.
- `create.blade.php` é utilizado por `create()`.
- `edit.blade.php` é utilizado por `edit()`.
- `show.blade.php` é utilizado por `show()`.
- `form.blade.php` reutiliza os campos dos formulários.

Não coloque consultas ao banco diretamente em Blade. A view deve apenas receber e apresentar os dados preparados pelo controller.

### Para alterar validações

As regras ficam no método `validar()` de cada controller. Depois de mudar uma regra:

1. atualize a mensagem exibida ao usuário;
2. atualize o campo no formulário;
3. execute o teste correspondente;
4. adicione um teste caso exista um novo cenário inválido.

### Para alterar a pesquisa

O método `index()` recebe o texto através de `pesquisa`. Preserve `withQueryString()` para que os filtros permaneçam ao mudar de página.

### Para alterar seeders

Evite criar registros duplicados. Use `updateOrCreate()` ou outra regra de existência quando o seeder puder ser executado várias vezes.

Depois da alteração, execute:

```bash
php artisan migrate:fresh --seed
```

Esse comando apaga o banco atual. Não utilize em produção.

## Padrão de escrita recomendado

Mantenha nomes em português brasileiro nas variáveis e nos métodos específicos da aplicação:

- `pesquisa`
- `validar`
- `categoria`
- `tipoVinho`
- `fornecedor`
- `dataValidade`
- `categorias`
- `tiposVinho`

Prefira nomes claros e completos:

```php
$categorias = Categoria::orderBy('nome')->paginate(10);
```

Evite abreviações obscuras e nomes genéricos como `$dados`, `$temp` ou `$x`, exceto em loops ou trechos extremamente simples.

Métodos nativos do framework continuam com o nome original para não quebrar a API:

```php
public function index(Request $request): View
{
    // código da aplicação
}
```

## Boas práticas antes de concluir uma alteração

Antes de finalizar uma manutenção:

1. faça a alteração pequena e objetiva;
2. preserve rotas, nomes de Models e nomes de relações;
3. execute `php artisan migrate` ou `migrate:fresh --seed` em ambiente local;
4. execute os testes afetados;
5. execute o formatador Pint;
6. execute o build do frontend;
7. confira a aplicação pelo navegador.

Comandos principais:

```bash
php artisan route:list
php artisan migrate:fresh --seed
php artisan test --compact
vendor/bin/pint --dirty --format agent
npm run build
php artisan serve
```

Para executar o teste de um arquivo específico:

```bash
php artisan test --compact tests/Feature/CategoriaCrudTest.php
```

## Requisitos do trabalho

O arquivo [requisitos necessários para o trabalho.txt](/home/octavioguadagnintecchio/dev/prototipo_software_sweet_wine/docs/requisitos%20necessários%20para%20o%20trabalho.txt) contém a especificação utilizada como base.

De forma resumida, o projeto contempla:

- desenvolvimento em PHP com Laravel;
- padrão MVC;
- pelo menos três cadastros básicos;
- cadastro com chave estrangeira;
- banco projetado por migrations;
- paginação;
- pesquisa;
- seeders;
- SweetAlert;
- cards no dashboard.
