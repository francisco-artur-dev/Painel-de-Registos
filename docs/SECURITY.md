# Segurança e primeiro acesso administrativo

O painel não possui registo público. As rotas de gestão exigem uma sessão autenticada e a permissão administrativa `is_admin`.

## Criar o primeiro administrador

1. Configure `ADMIN_NAME`, `ADMIN_EMAIL` e `ADMIN_PASSWORD` no ambiente seguro do servidor.
2. Use uma palavra-passe aleatória e exclusiva com pelo menos 16 caracteres.
3. Execute `php artisan migrate --force`.
4. Execute `php artisan db:seed --force` para criar ou actualizar a conta administrativa.
5. Remova as variáveis de bootstrap do ambiente depois de confirmar o acesso, se a política operacional assim o exigir.

Nunca coloque credenciais reais no repositório, ficheiros versionados, issues ou mensagens.

## Protecções

- Login com regeneração de sessão e logout com invalidação.
- Limite de cinco tentativas de login por minuto.
- Rotas CRUD protegidas por `auth` e pela Gate `manage-users`.
- Contas comuns não podem entrar no painel.
- O formulário de gestão não permite atribuir privilégios administrativos.
- Contas administrativas não podem ser apagadas pelo CRUD.

O envio de e-mail para recuperação de palavra-passe e a gestão de múltiplos administradores continuam a exigir configuração operacional antes de produção.
