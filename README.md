# ManicorePlay
Repositorio para o trabalho de POO.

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
