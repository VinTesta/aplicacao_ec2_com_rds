# Atividade: Elaboração de aplicação web integrada a um banco de dados

Este repositório contém o código-fonte de uma aplicação web simples desenvolvida como parte de um estudo sobre cloud computing e AWS.

## Descrição

A aplicação consiste em uma página web que se integra a um banco de dados para realizar operações de criação e listagem de registros em uma tabela de "produtos".

O projeto foi desenvolvido seguindo as seguintes etapas:
1.  Configuração de uma instância EC2 (t2.micro) com um servidor web Apache e PHP.
2.  Criação de uma instância de banco de dados RDS (db.t2.micro) utilizando MySQL.
3.  Desenvolvimento de uma aplicação PHP para conectar ao banco de dados e permitir:
    *   A inserção de novos produtos (nome e preço).
    *   A listagem dos produtos já cadastrados.

## Estrutura da Tabela `produtos`

A tabela `produtos` foi criada com a seguinte estrutura SQL:

```sql
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Arquivos da Aplicação

*   `index.php`: Contém o código principal da aplicação, incluindo a lógica de conexão com o banco de dados, o formulário para cadastro de produtos e a tabela para listagem dos mesmos.

## Demonstração em Vídeo

Uma demonstração da aplicação em execução, mostrando os serviços na AWS e o processo de deploy, está disponível no link abaixo:

[Link para o vídeo](https://drive.google.com/file/d/1-Q6Q1WyDw93mjpHI0ISCig0B-KiC89C5/view?usp=sharing)

## Tecnologias Utilizadas

*   **AWS EC2 (t2.micro):** Para hospedar a aplicação web.
*   **AWS RDS (db.t2.micro com MySQL):** Como serviço de banco de dados gerenciado.
*   **Apache:** Servidor web.
*   **PHP:** Linguagem de backend da aplicação.
*   **MariaDB/MySQL:** Sistema de gerenciamento de banco de dados.
