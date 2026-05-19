# Atividade Docker Compose (PHP + MySQL + Nginx)

Este projeto configura um ambiente local de desenvolvimento utilizando Docker Compose, contendo:
* **PHP 8.2-fpm** (com extensão PDO MySQL)
* **MySQL 8** (Banco de dados)
* **Nginx** (Servidor web na porta `8080`)

---

## Como Rodar o Projeto

### 1. Iniciar os Containers
Para compilar a imagem PHP e iniciar todos os serviços em segundo plano (background), execute:
```bash
docker compose up -d --build
```

### 2. Acessar a Aplicação
Após iniciar os containers, a aplicação estará disponível em:
👉 **[http://localhost:8080](http://localhost:8080)**

---

## Comandos Principais e Úteis

* **Ver status dos containers:**
  ```bash
  docker compose ps
  ```

* **Visualizar logs em tempo real:**
  ```bash
  docker compose logs -f
  ```

* **Parar e remover os containers:**
  ```bash
  docker compose down
  ```
