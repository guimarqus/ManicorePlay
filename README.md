# ManicorePlay
Repositorio para o trabalho de POO.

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
