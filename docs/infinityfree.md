# Publicação no InfinityFree

1. Crie um banco MySQL no painel do InfinityFree.
2. No phpMyAdmin do banco criado, selecione o banco e importe o arquivo `database/sql/infinityfree-users.sql`.
3. No painel **MySQL Databases**, confira o host e o nome do banco configurados em `config/database.local.php`. A senha MySQL é a senha da conta de hospedagem.
4. Envie os arquivos do site para `htdocs`, incluindo o `.htaccess`. Envie também `config/database.local.php` para `htdocs/config/` pelo gerenciador de arquivos ou FTP, pois o Git ignora esse arquivo.
5. Acesse o domínio pelo arquivo `index.php`.

O arquivo `.htaccess` já redireciona as páginas antigas `.html` para as versões `.php`.

O perfil do InfinityFree é ativado quando o projeto está dentro do diretório da conta de hospedagem. No XAMPP, `config/conexao.php` usa os padrões locais ou as variáveis `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASSWORD`.
