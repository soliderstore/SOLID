# Publicação no InfinityFree

## Conectar o site ao banco

1. No painel **MySQL Databases**, identifique o banco existente da loja. Crie um banco se esta for a primeira instalação.
2. Envie o projeto para `htdocs`, incluindo o `.htaccess` e as pastas `admin/`, `api/` e `pages/`.
3. Na hospedagem, crie `htdocs/config/database.local.php` a partir de `config/database.example.php`. Preencha `host`, `name` e `user` exatamente como aparecem no painel. Em `password`, use a senha da conta de hospedagem. O arquivo deve retornar o array diretamente, sem depender do caminho de instalação. O Git ignora esse arquivo, então envie-o por FTP ou crie-o pelo gerenciador de arquivos.
4. Abra `https://seu-dominio/pages/login.php`. Se a página informar que o banco está indisponível, confira se o arquivo está em `htdocs/config/`, se os quatro valores correspondem ao painel e se o banco selecionado contém a tabela `users`.

O XAMPP continua usando a configuração local ou as variáveis `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASSWORD`. No plano gratuito do InfinityFree, use o phpMyAdmin do painel para acessar o banco e aplicar migrações. [Acesso ao MySQL no InfinityFree](https://forum.infinityfree.com/t/connecting-to-mysql-from-an-external-application/49339)

## Preservar as contas e instalar o painel

1. No phpMyAdmin da hospedagem, selecione o banco configurado no site. Se já houver dados, exporte um backup antes de importar os scripts.
2. Se a tabela `users` ainda não existir, importe `database/sql/infinityfree-users.sql`. Em bancos antigos onde `users` já existe e falta a coluna `coupon_used`, importe `database/sql/add-coupon-used.sql`.
3. Importe, nesta ordem, `database/sql/admin-panel.sql`, `database/sql/orders.sql`, `database/sql/admin-pwa.sql` e `database/sql/product-reviews.sql`.
4. Se as contas existem apenas no XAMPP, é preciso transferir as linhas de `users` para o banco publicado. Quando a tabela de destino estiver vazia, use uma exportação somente de dados com os nomes das colunas, preservando os IDs e os valores de `password_hash`. Exclua a coluna gerada `cpf_unique` da exportação. Se houver contas nos dois bancos, confira e concilie os registros antes de importar para evitar conflito de IDs e e-mails.
5. Para liberar o painel para uma conta existente, abra a aba **SQL** no phpMyAdmin e execute a consulta abaixo, substituindo o e-mail pelo endereço exato da conta administrativa. A conta precisa existir na tabela `users`. Se for uma instalação vazia, cadastre a conta normalmente pela loja antes de conceder a permissão.

```sql
UPDATE users SET is_admin = 1 WHERE email = 'administrador@exemplo.com';
```

Entre na loja com essa conta e clique em **Admin** no menu superior para acessar o painel. [Recursos disponíveis no plano gratuito](https://forum.infinityfree.com/t/what-can-i-do-with-my-hosting-account/49316)

## Transferir os produtos da loja

O script `admin-panel.sql` cria a tabela `products`. Os produtos cadastrados ficam no banco de origem, com suas fotos em `assets/images/`.

1. No phpMyAdmin da hospedagem, confira o catálogo no mesmo banco configurado no site.

   ```sql
   SELECT COUNT(*) AS total, COUNT(CASE WHEN active = 1 THEN 1 END) AS publicados
   FROM products;
   ```

2. Se a tabela estiver vazia e a origem for o XAMPP, exporte somente os dados de `products` com as colunas `id`, `data` e `active`. No phpMyAdmin da hospedagem, importe os dados sem comandos `DROP TABLE`, `TRUNCATE` ou `REPLACE`. Se a tabela já tiver produtos, compare com a origem e ajuste a publicação pelo painel da loja. Preserve os IDs usados pelos pedidos e pelas páginas dos produtos.
3. Envie também as fotos do catálogo em `assets/images/products/` e `assets/images/uploads/`. Confira se os produtos publicados, fotos e preços aparecem na aba **Shop**.
