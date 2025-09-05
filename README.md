# Simulador de Carrinho de Compras

# Disciplina
Design Patterns & Clean Code  

# Integrantes
- Nome: Mateus Felix  
- Nome: Gabriel Barboza


# Descrição
Sistema simples em PHP puro, que simula um carrinho de compras em um e-commerce  
O projeto segue as práticas PSR-12, KISS e DRY e não utiliza banco de dados, apenas arrays  



# Como rodar o projeto
1. Instale, inicie o XAMP e aperte "start" no Apache
2. Coloque os arquivos do projeto na pasta:  
   
   Este Computador/Disco Local/xampp/htdocs/carrinho
   
3. Acesse no navegador:  
   
   http://localhost/carrinho
   



# Funcionalidades
-  Listar produtos disponíveis.  
-  Adicionar item ao carrinho (com validação de estoque) 
-  Remover item do carrinho (estoque restaurado) 
-  Listar itens do carrinho (quantidade, subtotal e total) 
-  Calcular o valor total
-  Aplicar cupom de desconto (`DESCONTO10` → 10% no total) 



# Casos de uso

# Caso 1 — Usuário adiciona um produto válido
- *Entrada:* id=1, quantidade=2  
- *Saída esperada:* Produto adicionado, estoque atualizado  

# Caso 2 — Usuário tenta adicionar além do estoque
- *Entrada:* id=3, quantidade=10  
- *Saída esperada:* Mensagem → *"Estoque insuficiente"* 

# Caso 3 — Usuário remove um produto do carrinho
- *Entrada:* id=2  
- *Saída esperada:* Produto removido, estoque restaurado

# Caso 4 — Aplicação de cupom de desconto
- *Entrada:* `DESCONTO10`  
- *Saída esperada:* Valor total reduzido em 10%



# Limitações
- Não persiste dados, apenas em memória com arrays 
- Não possui login de usuário
- Não possui interface gráfica 
- Apenas PHP puro sem frameworks
