# 📚 CRUD Biblioteca (PHP + MySQL)

## 🔹 Descrição
Este projeto é uma aplicação CRUD para gerenciar uma biblioteca, com as seguintes entidades:

- **Escritores** (antes era autores)
- **Livros** (FK → escritores)
- **Leitores**
- **Empréstimos**

O projeto permite criar, listar, atualizar e excluir registros de todas as tabelas, além de aplicar regras de negócio, como limite de empréstimos e validação de datas.

---

## ⚙️ Pré-requisitos
- XAMPP instalado (Apache + MySQL)
- Navegador
- Editor de código (VS Code recomendado)

---

## 🚀 Como rodar no XAMPP
1. Copie a pasta `crud-biblioteca` para `htdocs` do XAMPP.
2. Inicie Apache e MySQL no XAMPP.
3. Abra o phpMyAdmin (`http://localhost/phpmyadmin`) e execute os scripts SQL:
   ```sql
   SOURCE db/schema.sql;
   SOURCE db/seed.sql;