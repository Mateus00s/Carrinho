<?php

declare(strict_types=1);


$produtos = [
    ['id' => 1, 'nome' => 'Camiseta', 'preco' => 59.90, 'estoque' => 10],
    ['id' => 2, 'nome' => 'Calça Jeans', 'preco' => 129.90, 'estoque' => 5],
    ['id' => 3, 'nome' => 'Tênis', 'preco' => 199.90, 'estoque' => 3],
];


$carrinho = [];
$descontoPercentual = 0.0;

// Funções
function encontrarProduto(array &$produtos, int $id): ?array
{
    foreach ($produtos as &$produto) {
        if ($produto['id'] === $id) {
            return $produto;
        }
    }
    return null;
}

function adicionarItem(array &$carrinho, array &$produtos, int $id, int $quantidade): string
{
    foreach ($produtos as &$produto) {
        if ($produto['id'] === $id) {
            if ($quantidade <= 0) {
                return 'Quantidade inválida.<br>';
            }
            if ($produto['estoque'] < $quantidade) {
                return 'Estoque insuficiente.<br>';
            }

            if (isset($carrinho[$id])) {
                $novaQtd = $carrinho[$id]['quantidade'] + $quantidade;
                if ($novaQtd > $produto['estoque']) {
                    return 'Estoque insuficiente para a quantidade total.<br>';
                }
                $carrinho[$id]['quantidade'] = $novaQtd;
                $carrinho[$id]['subtotal'] = $produto['preco'] * $novaQtd;
            } else {
                $carrinho[$id] = [
                    'id_produto' => $id,
                    'quantidade' => $quantidade,
                    'subtotal' => $produto['preco'] * $quantidade
                ];
            }

            $produto['estoque'] -= $quantidade;
            return 'Produto adicionado ao carrinho.<br>';
        }
    }
    return 'Produto não encontrado.<br>';
}

function removerItem(array &$carrinho, array &$produtos, int $id): string
{
    if (!isset($carrinho[$id])) {
        return 'Produto não encontrado no carrinho.<br>';
    }

    $quantidade = $carrinho[$id]['quantidade'];

    foreach ($produtos as &$produto) {
        if ($produto['id'] === $id) {
            $produto['estoque'] += $quantidade;
            break;
        }
    }

    unset($carrinho[$id]);
    return 'Produto removido do carrinho.<br>';
}

function listarItens(array $carrinho, array $produtos): void
{
    if (empty($carrinho)) {
        echo "Carrinho vazio.<br>";
        return;
    }

    echo "<h3>Itens no carrinho:</h3>";
    echo "<ul>";
    foreach ($carrinho as $item) {
        $produto = encontrarProduto($produtos, $item['id_produto']);
        echo "<li>{$produto['nome']} x {$item['quantidade']} = R$ "
            . number_format($item['subtotal'], 2, ',', '.') . "</li>";
    }
    echo "</ul>";
}

function calcularTotal(array $carrinho, float $desconto): float
{
    $total = 0.0;
    foreach ($carrinho as $item) {
        $total += $item['subtotal'];
    }
    if ($desconto > 0) {
        $total -= $total * $desconto;
    }
    return $total;
}

function aplicarCupom(string $cupom, float &$desconto): string
{
    if (strtoupper(trim($cupom)) === 'DESCONTO10') {
        $desconto = 0.10;
        return 'Cupom aplicado: 10% de desconto.<br>';
    }
    return 'Cupom inválido.<br>';
}

// -------------------------
// Casos de uso (testes)
// -------------------------

echo adicionarItem($carrinho, $produtos, 1, 2); // Caso 1
echo adicionarItem($carrinho, $produtos, 3, 10); // Caso 2
echo adicionarItem($carrinho, $produtos, 2, 1);
echo removerItem($carrinho, $produtos, 2);       // Caso 3
echo aplicarCupom('DESCONTO10', $descontoPercentual); // Caso 4

listarItens($carrinho, $produtos);

echo "<strong>Total com desconto: R$ "
    . number_format(calcularTotal($carrinho, $descontoPercentual), 2, ',', '.') . "</strong><br>";
