# Banco de dados SØLID (XAMPP)

1. Abra o **XAMPP Control Panel** e inicie **Apache** e **MySQL**.
2. Acesse `http://localhost/phpmyadmin`.
3. Clique em **Importar** e selecione o arquivo `database/sql/solid.sql`.
4. Se `config/conexao.php` ainda não existir, copie `config/conexao.example.php` para esse caminho.
5. Abra o projeto por `http://localhost/SOLID/`.

Para uma instalação que usa o nome `solid_store`, importe `database/sql/solid_store.sql` e configure `DB_NAME` com esse nome.

O `config/conexao.php` já usa os padrões do XAMPP:

- Banco: `solid`
- Usuário: `root`
- Senha: vazia

Se o seu MySQL usar outra senha, defina a variável de ambiente `DB_PASSWORD`.
