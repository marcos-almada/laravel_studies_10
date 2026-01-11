# 🔒 Estudo de Autorização com Gates

 O foco deste módulo foi implementar controle de acesso (ACL) utilizando **Laravel Gates**, uma abordagem baseada em closures para determinar se um usuário pode ou não executar uma ação.

## 🚀 O que foi abordado

- **Conceito de Gates:** Entendimento de como os Gates funcionam como "portões" que permitem ou negam ações.
- **Preparação de Ambiente:** Adaptação do banco de dados para suportar regras de negócio (ex: usuário admin vs. comum).
- **Login Rápido:** Implementação de um sistema de "Login com um clique" para agilizar os testes de diferentes perfis de usuário.
- **Definição de Gates:** Uso do `Gate::define` para criar regras de autorização claras.
- **Uso no Blade:** Utilização das diretivas `@can` e `@cannot` para ocultar ou exibir elementos da interface com base nas permissões.
- **Lógicas Complexas:** Criação de Gates que avaliam condições mais elaboradas do que apenas verdadeiro/falso.

## 🛠️ Tecnologias Utilizadas

- **PHP 8.x**
- **Laravel 11**
- **Laravel Gates** (Sistema nativo de autorização)
- **Blade Directives** (`@can`, `@cannot`)
- **Seeding** (Para criar usuários com diferentes permissões para teste)
