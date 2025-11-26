<?php
if(!isset($_SESSION)) {
    session_start();
}

// Se não tiver usuário logado, expulsa para o login
if(!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

include 'conexao.php';
// ... resto do código ...
?>



<?php
include 'conexao.php';
$msg = "";
$tipo_msg = ""; // Para controlar a cor do alerta (sucesso ou erro)

// --- FUNÇÃO "LIMPA NÚMERO" ---
// Garante que 1.000,00 vire 1000.00 para o banco não errar a conta
function limpar_numero($valor) {
    if(empty($valor)) return 0;
    // 1. Remove ponto de milhar
    $valor = str_replace('.', '', $valor);
    // 2. Troca vírgula por ponto decimal
    $valor = str_replace(',', '.', $valor);
    return (float)$valor;
}

// --- PROCESSAR VENDA ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_revendedor = isset($_POST['id_revendedor']) ? (int)$_POST['id_revendedor'] : 0;
    $id_sabor = isset($_POST['id_sabor']) ? (int)$_POST['id_sabor'] : 0;
    
    // Aplica a limpeza na quantidade
    $qtd_form = $_POST['qtd'];
    $qtd = limpar_numero($qtd_form);

    // VALIDAÇÃO
    if ($id_revendedor <= 0) {
        $msg = "ERRO: É obrigatório selecionar um Revendedor!";
        $tipo_msg = "erro";
    } elseif ($id_sabor <= 0 || $qtd <= 0) {
        $msg = "ERRO: Preencha o produto e a quantidade corretamente.";
        $tipo_msg = "erro";
    } else {
        // Buscar preço (O banco já devolve com ponto, ex: 2.50)
        $busca_preco = $conn->query("SELECT preco FROM sabores WHERE id = $id_sabor");
        
        if ($busca_preco && $busca_preco->num_rows > 0) {
            $dados_preco = $busca_preco->fetch_assoc();
            $preco_unitario = (float)$dados_preco['preco'];
            
            // CÁLCULO
            $total = $qtd * $preco_unitario;

            $stmt = $conn->prepare("INSERT INTO vendas (id_revendedor, id_sabor, quantidade, valor_total, data_venda) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("iiid", $id_revendedor, $id_sabor, $qtd, $total);
            
            if($stmt->execute()) {
                // Formata para exibir bonitinho na mensagem (R$ 1.250,00)
                $msg = "Venda registrada! Total: R$ " . number_format($total, 2, ',', '.');
                $tipo_msg = "sucesso";
            } else {
                $msg = "Erro no banco de dados: " . $conn->error;
                $tipo_msg = "erro";
            }
        } else {
            $msg = "Erro: Produto não encontrado.";
            $tipo_msg = "erro";
        }
    }
}

// --- CONSULTAS PARA A TELA ---
// 1. Busca Revendedores
$lista_revendedores = $conn->query("SELECT * FROM revendedores ORDER BY nome ASC");

// 2. CORREÇÃO DO ERRO: Definir a variável que faltava
$tem_revendedores = ($lista_revendedores && $lista_revendedores->num_rows > 0);

// 3. Busca Sabores
$lista_sabores = $conn->query("SELECT * FROM sabores ORDER BY nome ASC");

// 4. Busca Histórico
$historico_vendas = $conn->query("
    SELECT v.*, r.nome as cliente, s.nome as sabor 
    FROM vendas v 
    JOIN revendedores r ON v.id_revendedor = r.id 
    JOIN sabores s ON v.id_sabor = s.id 
    ORDER BY v.data_venda DESC LIMIT 10
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fábrica - Vendas</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .alert-erro { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-sucesso { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .aviso-bloqueio { text-align: center; padding: 40px; background: #fff3cd; color: #856404; border-radius: 8px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🏭 Fábrica de Picolés</h1>
<div class="nav-links">
    <a href="index.php">Dashboard</a>
    <a href="cadastros.php">Cadastros</a>
    <a href="producao.php">Produção</a>
    <a href="vendas.php">Vendas</a>
    <a href="relatorios.php">Relatórios</a>
    <a href="logout.php" style="background-color: #e74c3c; color: white; border-radius: 5px; padding: 8px 15px; margin-left: 10px;">
        Sair 
    </a>
</div>
    </nav>

    <div class="container">
        <h2>💰 Nova Venda</h2>
        
        <?php if($msg): ?>
            <div class="alert <?php echo ($tipo_msg == 'erro' ? 'alert-erro' : 'alert-sucesso'); ?>">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <?php if (!$tem_revendedores): ?>
            <div class="aviso-bloqueio">
                <h3>⚠️ Impossível realizar vendas</h3>
                <p>Não há revendedores cadastrados no sistema. Você precisa cadastrar pelo menos um cliente para lançar vendas.</p>
                <a href="cadastros.php" class="btn btn-success">Ir para Cadastros</a>
            </div>
        <?php else: ?>
            <form method="POST">
                <div class="form-grid">
                    <div class="input-group">
                        <label>Cliente (Revendedor) *</label>
                        <select name="id_revendedor" required>
                            <option value="">-- Selecione --</option>
                            <?php 
                            $lista_revendedores->data_seek(0); 
                            while($r = $lista_revendedores->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $r['id']; ?>">
                                    <?php echo htmlspecialchars($r['nome']); ?> 
                                    (<?php echo !empty($r['cnpj']) ? $r['cnpj'] : 'S/ CNPJ'; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="input-group">
                        <label>Produto *</label>
                        <select name="id_sabor" required>
                            <option value="">-- Selecione --</option>
                            <?php while($s = $lista_sabores->fetch_assoc()): ?>
                                <option value="<?php echo $s['id']; ?>">
                                    <?php echo htmlspecialchars($s['nome']); ?> 
                                    (R$ <?php echo number_format($s['preco'], 2, ',', '.'); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="input-group">
                        <label>Quantidade *</label>
                        <input type="text" name="qtd" required placeholder="Ex: 1.000">
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Finalizar Venda</button>
            </form>
        <?php endif; ?>

        <h3 style="margin-top: 40px">Histórico Recente</h3>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Revendedor</th>
                    <th>Produto</th>
                    <th>Qtd</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($historico_vendas->num_rows > 0): ?>
                    <?php while($venda = $historico_vendas->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d/m/Y H:i', strtotime($venda['data_venda'])); ?></td>
                        <td><?php echo htmlspecialchars($venda['cliente']); ?></td>
                        <td><?php echo htmlspecialchars($venda['sabor']); ?></td>
                        <td><?php echo number_format($venda['quantidade'], 0, ',', '.'); ?></td>
                        <td style="color: green; font-weight: bold;">
                            R$ <?php echo number_format($venda['valor_total'], 2, ',', '.'); ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center">Nenhuma venda registrada.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>