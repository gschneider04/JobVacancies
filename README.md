# LAMP Stack utilizando Docker :whale:

Este projeto utiliza três contêineres: **PHP + Apache**, **MySQL 8.3** e **phpMyAdmin**, todos orquestrados via *Docker Compose*.  
As configurações do **Apache** e do **PHP** podem ser personalizadas através dos arquivos `apache.conf` e `php.ini` na raiz do projeto.

## Pré-requisitos

- [Docker](https://docs.docker.com/get-docker/)
- [Docker Compose](https://docs.docker.com/compose/install/)

## Como executar

1. Entre na raiz do projeto.
2. Execute o comando abaixo para subir os contêineres:
   ```
   docker-compose up
   ```
   Para rodar em modo desatachado (background):
   ```
   docker-compose up -d
   ```
3. Para parar os contêineres:
   ```
   docker-compose stop
   ```

## Acessos

- **Aplicação PHP/Apache:** [http://localhost:8081](http://localhost:8081)
- **phpMyAdmin:** [http://localhost:8082](http://localhost:8082)
- **MySQL:** Porta `3406` (para clientes externos, como Workbench/DBeaver)

## Observações

- Se já houver Apache ou MySQL rodando localmente nas portas padrão, altere as portas no arquivo `docker-compose.yml` conforme necessário.
- O volume do banco de dados (`./database`) garante persistência dos dados mesmo após reiniciar ou remover os contêineres.
- As imagens utilizadas são:
  - **PHP:** `php:8.3-apache`
  - **MySQL:** `mysql:8.3`
  - **phpMyAdmin:** `phpmyadmin/phpmyadmin:latest`

Mais detalhes sobre Docker e Docker Compose podem ser encontrados em [Docker](https://docs.docker.com/) e [DockerCompose](https://docs.docker.com/compose/) :whale2: :penguin:

