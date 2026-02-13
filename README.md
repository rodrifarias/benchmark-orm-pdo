# Benchmark ORM x PDO
Um projeto para comparação de performance entre ORMs e PDO

## ️🛠️ Stack Tecnológica
- **PHP 8.4**
- **SQLite** 

## 🚀 Como iniciar e fazer os testes
Instalação das dependências
```bash
composer install 
```

Comando para fazer o insert
```bash
time php bin/console.php persistence:run {type} {quantity} 
```

```bash
# Teste de 10000 inserts com PDO
time php bin/console.php persistence:run pdo 10000 
```

```bash
# Teste de 100000 inserts com Doctrine
time php bin/console.php persistence:run doctrine 100000 
```

```bash
# Teste de 1000000 inserts com Eloquent
time php bin/console.php persistence:run eloquent 1000000 
```

## 📊 Resultados
![Resultado](./resultado.png)
