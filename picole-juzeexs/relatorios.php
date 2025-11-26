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

// --- FUNÇÃO: GERAR E SALVAR RELATÓRIO NO BANCO ---
if (isset($_POST['fechar_caixa'])) {
    $data_hoje = date('Y-m-d');
    
    // 1. Verifica se já não foi fechado hoje
    $check = $conn->query("SELECT id FROM fechamentos WHERE data_referencia = '$data_hoje'");
    
    if ($check->num_rows == 0) {
        // 2. Calcula os totais do dia
        $sql_calc = "SELECT SUM(valor_total) as total, COUNT(*) as qtd FROM vendas WHERE DATE(data_venda) = '$data_hoje'";
        $res = $conn->query($sql_calc)->fetch_assoc();
        
        $total = $res['total'] ? $res['total'] : 0;
        $qtd = $res['qtd'];
        
        // 3. Pega o sabor top do dia
        $sql_sabor = "SELECT s.nome FROM vendas v JOIN sabores s ON v.id_sabor = s.id 
                      WHERE DATE(v.data_venda) = '$data_hoje' 
                      GROUP BY s.nome ORDER BY SUM(v.quantidade) DESC LIMIT 1";
        $res_sabor = $conn->query($sql_sabor);
        $top_sabor = ($res_sabor->num_rows > 0) ? $res_sabor->fetch_assoc()['nome'] : "N/A";

        // 4. MANDA PARA O BANCO DE DADOS (INSERT)
        $stmt = $conn->prepare("INSERT INTO fechamentos (data_referencia, total_faturado, qtd_pedidos, sabor_mais_vendido) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdis", $data_hoje, $total, $qtd, $top_sabor);
        
        if($stmt->execute()) {
            $msg = "Relatório diário salvo no banco com sucesso!";
        } else {
            $msg = "Erro ao salvar relatório: " . $conn->error;
        }
    } else {
        $msg = "O caixa de hoje já foi fechado e salvo anteriormente.";
    }
}

// --- BUSCAR DADOS ---
// Lista de Relatórios Salvos
$lista_fechamentos = $conn->query("SELECT * FROM fechamentos ORDER BY data_referencia DESC");

// Detalhe dos Pedidos (Vendas)
$lista_pedidos = $conn->query("
    SELECT v.*, r.nome as cliente, s.nome as sabor 
    FROM vendas v 
    JOIN revendedores r ON v.id_revendedor = r.id 
    JOIN sabores s ON v.id_sabor = s.id 
    ORDER BY v.data_venda DESC LIMIT 50
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatórios e Fechamento</title>
    <link rel="stylesheet" href="style.css">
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
        <h2>📈 Relatórios e Fechamento</h2>
        
        <?php if($msg): ?>
            <div class="alert" style="background:#d1ecf1; color:#0c5460; padding:15px; margin-bottom:20px; border-radius:5px;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div style="background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 30px; display:flex; justify-content:space-between; align-items:center;">
            <div>
                <h3 style="margin:0">Fechar Caixa Hoje</h3>
                <p style="margin:5px 0 0; color:#666;">Isso salvará o resumo das vendas de hoje (<?php echo date('d/m/Y'); ?>) na tabela de relatórios.</p>
            </div>
            <form method="POST">
                <button type="submit" name="fechar_caixa" class="btn btn-success" style="padding: 12px 25px;">
                    💾 Gerar e Salvar Relatório
                </button>
            </form>
        </div>

        <h3>📚 Histórico de Relatórios Salvos</h3>
        <table style="margin-bottom: 40px;">
            <thead>
                <tr>
                    <th>Data Referência</th>
                    <th>Faturamento</th>
                    <th>Qtd Pedidos</th>
                    <th>Top Sabor</th>
                    <th>Gerado em</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($lista_fechamentos->num_rows > 0): ?>
                    <?php while($f = $lista_fechamentos->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($f['data_referencia'])); ?></td>
                        <td style="color:green; font-weight:bold;">R$ <?php echo number_format($f['total_faturado'], 2, ',', '.'); ?></td>
                        <td><?php echo $f['qtd_pedidos']; ?></td>
                        <td><?php echo $f['sabor_mais_vendido']; ?></td>
                        <td style="font-size:0.8rem; color:#888;"><?php echo date('d/m/Y H:i', strtotime($f['data_geracao'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center">Nenhum relatório fechado ainda.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3>📋 Detalhamento de Pedidos (Vendas Recentes)</h3>
        <table>
            <thead>
                <tr>
                    <th>Data/Hora</th>
                    <th>Cliente</th>
                    <th>Sabor</th>
                    <th>Qtd</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while($v = $lista_pedidos->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('d/m/Y H:i', strtotime($v['data_venda'])); ?></td>
                    <td><?php echo $v['cliente']; ?></td>
                    <td><?php echo $v['sabor']; ?></td>
                    <td><?php echo $v['quantidade']; ?></td>
                    <td>R$ <?php echo number_format($v['valor_total'], 2, ',', '.'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</body>
</html>