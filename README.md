# ManicorePlay
Repositorio para o trabalho de POO.

## Descrição do sistema

O ManicorePlay é um sistema de streaming em catálogo desenvolvido em PHP com Programação Orientada a Objetos, inspirado em plataformas como Netflix e Disney+. O visitante pode criar uma conta, fazer login e explorar um catálogo com filmes, séries e documentários, com filtros por tipo, gênero e busca por título, além de links para os trailers. Usuários autenticados podem avaliar as mídias com notas de 1 a 5 estrelas e comentários de até 500 caracteres, com bloqueio para avaliações duplicadas. O projeto oferece interface web (`index.php`, usando sessão) e demonstração interativa no terminal (`app.php`, usando memória).

## Estrutura do projeto

- **`Models/`**: classes principais do sistema. `Midia` é a classe base; `Filme`, `Serie` e `Documentario` são seus tipos concretos; `Catalogo` gerencia as mídias; `Usuario` representa as contas; e `Avaliacao` guarda notas e comentários.
- **`Factories/`**: contém `MidiaFactory`, que cria o tipo de mídia adequado a partir dos dados recebidos. `exemplo_factory.php` mostra um exemplo de uso da fábrica.
- **`Exceptions/`**: exceções para situações específicas, como tipo de mídia inválido, nota inválida, comentário inválido, avaliação duplicada e usuário não autenticado.
- **`Imagens/`**: arquivos visuais da identidade do projeto: a logo e o ícone exibido na aba do navegador.
- **`.vs/`**: arquivos auxiliares gerados pelo Visual Studio; não contém as funcionalidades do sistema.
- **`index.php`**: interface web para criar conta, entrar, consultar o catálogo, assistir aos trailers e avaliar as mídias.
- **`app.php`**: versão interativa do sistema executada no terminal.
- **`README.md`**: documentação do projeto e instruções de execução.
- **`.gitignore`**: lista arquivos que o Git deve ignorar.

## Executar a demonstracao

Com PHP instalado, execute `php app.php` no terminal. As contas e avaliacoes ficam em memoria e sao apagadas ao encerrar o programa.

Para abrir a interface web, execute `php -S localhost:8000` na pasta do projeto e acesse `http://localhost:8000` no navegador. As contas e avaliacoes da interface ficam na sessao do navegador e deixam de existir quando a sessao expira.

## Conceitos de Programacao Orientada a Objetos

- **Abstracao:** `Midia` define os dados e comportamentos comuns do catalogo, sem representar um tipo concreto de conteudo.
- **Heranca:** `Filme`, `Serie` e `Documentario` herdam propriedades e comportamentos de `Midia` e acrescentam suas caracteristicas especificas.
- **Polimorfismo:** o `Catalogo` trabalha com diferentes objetos como `Midia`. Cada subtipo implementa `getDetalhes()` de acordo com seu proprio tipo.
- **Encapsulamento:** as classes protegem seus atributos com visibilidade `private` ou `protected` e disponibilizam metodos para consultar ou alterar os dados.
- **Associacao:** `Avaliacao` relaciona um `Usuario` a uma `Midia` pelos identificadores. `Catalogo` mantem uma colecao de objetos `Midia`.
- **Padrao Factory:** `MidiaFactory` centraliza a criacao de filmes, series e documentarios conforme o tipo recebido.
- **Tratamento de erros:** excecoes como `NotaInvalidaException`, `ComentarioInvalidoException` e `TipoMidiaInvalidoException` representam erros especificos de validacao.

Esses conceitos aparecem no fluxo de criar uma conta, consultar o catalogo e registrar notas e comentarios.

## Tabela de técnicas de POO

| Técnica | Onde foi implementada (arquivo / classe) |
|---|---|
| Classes e objetos | `Models/Usuario.php`, `Models/Midia.php`, `Models/Filme.php`, `Models/Serie.php`, `Models/Documentario.php`, `Models/Catalogo.php`, `Models/Avaliacao.php`, `Factories/MidiaFactory.php` |
| Encapsulamento | `Models/Usuario.php` (`Usuario`), `Models/Midia.php` (`Midia`), `Models/Filme.php` (`Filme`), `Models/Serie.php` (`Serie`), `Models/Documentario.php` (`Documentario`), `Models/Avaliacao.php` (`Avaliacao`) e `Models/Catalogo.php` (`Catalogo`) |
| Construtores | `Usuario::__construct`, `Midia::__construct`, `Filme::__construct`, `Serie::__construct`, `Documentario::__construct`, `Avaliacao::__construct` |
| Abstração | `Models/Midia.php` (`abstract class Midia` e método abstrato `getDetalhes()`) |
| Herança | `Models/Filme.php`, `Models/Serie.php` e `Models/Documentario.php` herdam de `Midia`; exceções em `exceptions/` herdam de `InvalidArgumentException` e `RuntimeException` |
| Polimorfismo | `Models/Catalogo.php` (`adicionarMidia(Midia $midia)`) e sobrescrita de `getDetalhes()` em `Filme`, `Serie` e `Documentario` |
| Associação / Agregação | `Models/Avaliacao.php` (associa `Usuario` e `Midia` pelos IDs) e `Models/Catalogo.php` (agrega objetos `Midia`) |
| Atributos, constantes e métodos estáticos | `Models/Usuario.php` (`TAMANHO_MINIMO_SENHA`, `$totalUsuariosCriados`), `Models/Catalogo.php` (`CLASSES_POR_TIPO`) e `Factories/MidiaFactory.php` (`MidiaFactory::criar()`) |
| Padrão Factory | `Factories/MidiaFactory.php` (`MidiaFactory::criar()`) |
| Exceções personalizadas e validação (`try/catch`) | `exceptions/NotaInvalidaException.php`, `exceptions/ComentarioInvalidoException.php`, `exceptions/AvaliacaoDuplicadaException.php`, `exceptions/UsuarioNaoAutenticadoException.php` e `exceptions/TipoMidiaInvalidoException.php` |

AUTORIA POR INTEGRANTE:
- Antônio Sidnei Flores Marques Neto Murcia - 2026106090018: responsável por `Models/Filme.php`, `Models/Serie.php`, `Models/Documentario.php`, `Factories/MidiaFactory.php`, `Factories/exemplo_factory.php`, `index.php` e `app.php`
- Guilherme Marques Guimarães - 2026106090041: responsável por `Models/Midia.php`, `Models/Avaliacao.php`, `exceptions/AvaliacaoDuplicadaException.php`, `exceptions/ComentarioInvalidoException.php`, `exceptions/NotaInvalidaException.php` e `exceptions/UsuarioNaoAutenticadoException.php`
- Lademila Geovanna da Silva Abreu - 2026106090005: responsável por `Models/Usuario.php`
- Maria Clara Freire Di Domenico - 2026106090042: responsável por `Models/Catalogo.php`, `exceptions/TipoMidiaInvalidoException.php`, filtros e busca do catálogo em `index.php` e `app.php`, e atualização do `README.md`
