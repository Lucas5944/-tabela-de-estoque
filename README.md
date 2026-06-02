<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

# Sistema de Controle de Equipamentos

## Sobre o Projeto

Este projeto foi desenvolvido utilizando Laravel e MySQL para realizar o gerenciamento de equipamentos eletrônicos.

O sistema permite cadastrar, editar, visualizar e excluir equipamentos, além de controlar o estoque disponível e os tipos de equipamentos cadastrados.

---

## Funcionalidades

### Tipos de Equipamentos

* Cadastro de tipos de equipamentos
* Edição de tipos cadastrados
* Exclusão de tipos cadastrados
* Listagem de todos os tipos

### Equipamentos

* Cadastro de equipamentos
* Edição de equipamentos
* Exclusão de equipamentos
* Controle de estoque
* Associação entre equipamento e tipo de equipamento

---

## Tecnologias Utilizadas

* PHP 8.2
* Laravel 12
* MySQL
* Blade
* Tailwind CSS
* XAMPP

---

## Estrutura do Banco de Dados

### Tabela tipos_equipamento

| Campo      | Tipo      |
| ---------- | --------- |
| id         | bigint    |
| nome       | varchar   |
| created_at | timestamp |
| updated_at | timestamp |

### Tabela equipamentos

| Campo                 | Tipo      |
| --------------------- | --------- |
| id                    | bigint    |
| tipo_equipamento_id   | bigint    |
| fabricante            | varchar   |
| processador           | varchar   |
| memoria_ram           | varchar   |
| armazenamento         | varchar   |
| tamanho_tela          | varchar   |
| sistema_operacional   | varchar   |
| tensao                | varchar   |
| cor                   | varchar   |
| conectividade         | varchar   |
| quantidade_estoque    | integer   |
| estoque_minimo_alerta | integer   |
| created_at            | timestamp |
| updated_at            | timestamp |

---

## Instalação

Clone o repositório:

```bash
git clone URL_DO_REPOSITORIO
```

Entre na pasta do projeto:

```bash
cd projeto
```

Instale as dependências:

```bash
composer install
```

Configure o arquivo .env com os dados do banco:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=loja_de_eletronicos
DB_USERNAME=root
DB_PASSWORD=
```

Execute as migrations:

```bash
php artisan migrate
```

Inicie o servidor:

```bash
php artisan serve
```

Acesse:

```text
http://127.0.0.1:8000
```

---

## Autor

Lucas Ferreira Bueno

Projeto desenvolvido para estudos de Laravel, banco de dados MySQL e desenvolvimento web.
