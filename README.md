# Lamon Serviços

Site institucional em PHP 8.1+, Bootstrap 5 e MySQL 5.7+/8, com página de links e painel administrativo. Implantação prevista em hospedagem PHP com DirectAdmin.

## Instalação

1. Copie `config.example.php` para `config.php` na raiz do site e informe as credenciais de MySQL, `base_url` e uma chave longa em `setup_key`.
2. Aponte o domínio para a pasta do projeto com PHP e extensões `pdo_mysql`, `fileinfo` e `session` habilitadas. Configure HTTPS.
3. Acesse `/admin/install`, informe a chave de instalação e cadastre o administrador. A instalação aplica as migrations do diretório `migrations/`.
4. Remova `setup_key` do arquivo de configuração após instalar. Acesse `/admin/` para fazer login, conferir as migrations, definir logo e favicon e administrar os links.
5. Garanta permissão de gravação para `uploads/` pelo usuário do PHP. As regras `.htaccess` bloqueiam execução PHP nessa pasta.

## Estrutura

- `/`: one page institucional responsiva.
- `/links`: página de links dinâmica.
- `/admin/`: login, manutenção, identidade visual e links.
- `/admin/install`: instalação inicial protegida por chave.
- `/migrations/`: scripts SQL versionados; somente arquivos previamente incluídos no deploy devem ser executados.

## Segurança

Nunca envie `config.php` ao Git. Use HTTPS, credenciais únicas e backup do banco antes de aplicar migrations. Em produção, habilite as regras do Apache/DirectAdmin e verifique as permissões de diretórios. O upload de identidade visual aceita PNG, JPG, WEBP e ICO (somente favicon), com tamanho máximo de 2 MB. Não é necessário acesso SSH ou Composer para a operação.

## Identidade visual

Base no Manual breve da marca Lamon (novembro/2026): azul `#052949`, apoio `#07558F`, dourado `#C69A47`, dourado claro `#E9C477`; títulos serifados e textos em Lato. As amostras da marca no PDF ainda trazem grafia incorreta em algumas artes; por isso o site usa assinatura tipográfica **LAMON** até que a logo correta seja enviada pelo painel.

## URLs amigáveis

O Apache precisa de `mod_rewrite` e permitir regras `.htaccess` na raiz do domínio. Rotas públicas: `/`, `/links`; administração: `/admin/`, `/admin/install`. Endereços antigos com `.php` redirecionam preservando os parâmetros e o método HTTP. A página de links mostra exclusivamente os links ativos cadastrados no painel, sem atalhos fixos duplicados. Nenhuma alteração no esquema MySQL é necessária.
