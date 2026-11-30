# ManicorePlay
Repositorio para o trabalho de POO.

## Executar a demonstracao

Com PHP instalado, execute `php app.php` no terminal. As contas e avaliacoes ficam em memoria e sao apagadas ao encerrar o programa.

Para abrir a interface web, execute `php -S localhost:8000` na pasta do projeto e acesse `http://localhost:8000` no navegador. As contas e avaliacoes da interface ficam na sessao do navegador e deixam de existir quando a sessao expira.

A demonstracao usa abstracao e heranca em `Midia`, `Filme`, `Serie` e `Documentario`; a `MidiaFactory` aplica o padrao Factory; e o `Catalogo` trata os tipos por meio da classe base `Midia`.
