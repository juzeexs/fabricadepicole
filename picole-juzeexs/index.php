
<?php
if(!isset($_SESSION)) {
    session_start();
}

if(!isset($_SESSION['id'])) {
    die("Você não pode acessar esta página porque não está logado.<p><a href=\"login.php\">Entrar</a></p>");
}

include 'conexao.php'; // Continua seu código normal abaixo...
// ...

include 'conexao.php';

// --- 1. Calcular Faturamento de Hoje ---
$hoje = date('Y-m-d');
$sql_faturamento = "SELECT SUM(valor_total) as total, COUNT(*) as qtd FROM vendas WHERE DATE(data_venda) = '$hoje'";
$result_fat = $conn->query($sql_faturamento);
$dados_hoje = $result_fat->fetch_assoc();
$faturamento_hoje = $dados_hoje['total'] ? $dados_hoje['total'] : 0;
$pedidos_hoje = $dados_hoje['qtd'];

// --- 2. Calcular Estoque Produzido (Total Geral) ---
$sql_estoque = "SELECT SUM(quantidade) as total FROM producao";
$result_est = $conn->query($sql_estoque);
$estoque_total = $result_est->fetch_assoc()['total'];

// --- 3. Buscar o Sabor Mais Vendido (Geral) ---
$sql_top = "SELECT s.nome, SUM(v.quantidade) as qtd_total 
            FROM vendas v JOIN sabores s ON v.id_sabor = s.id 
            GROUP BY s.nome ORDER BY qtd_total DESC LIMIT 1";
$result_top = $conn->query($sql_top);
$top_sabor = ($result_top->num_rows > 0) ? $result_top->fetch_assoc()['nome'] : "Nenhuma venda";

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Fábrica</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .card-kpi {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border-left: 5px solid var(--primary);
        }
        .card-kpi h3 { margin: 0 0 10px 0; font-size: 1rem; color: #7f8c8d; }
        .card-kpi .valor { font-size: 2rem; font-weight: bold; color: #2c3e50; }
        .card-kpi .sub { font-size: 0.85rem; color: #95a5a6; }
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
        <h2>📊 Visão Geral</h2>
        
        <div class="dashboard-grid">
            <div class="card-kpi" style="border-color: #2ecc71;">
                <h3>Faturamento Hoje</h3>
                <div class="valor">R$ <?php echo number_format($faturamento_hoje, 2, ',', '.'); ?></div>
                <div class="sub"><?php echo $pedidos_hoje; ?> pedidos realizados</div>
            </div>

            <div class="card-kpi" style="border-color: #3498db;">
                <h3>Produção Total</h3>
                <div class="valor"><?php echo $estoque_total ? $estoque_total : 0; ?> <small>unid.</small></div>
                <div class="sub">Picolés produzidos</div>
            </div>

            <div class="card-kpi" style="border-color: #f1c40f;">
                <h3>Carro Chefe</h3>
                <div class="valor" style="font-size: 1.5rem;"><?php echo $top_sabor; ?></div>
                <div class="sub">Sabor mais vendido</div>
            </div>
        </div>

        <div style="display:flex; gap: 20px;">
            <div style="flex:1; background:white; padding:20px; border-radius:10px; border:1px solid #eee;">
                <h3>🚀 Ações Rápidas</h3>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="vendas.php" class="btn btn-success" style="flex:1; text-align:center;">Nova Venda</a>
                    <a href="producao.php" class="btn" style="flex:1; text-align:center; background:#2c3e50; color:white;">Registrar Lote</a>
                </div>
            </div>
            
            <div style="flex:1; background:white; padding:20px; border-radius:10px; border:1px solid #eee;">
                <h3>⚠️ Avisos do Sistema</h3>
                <?php if($pedidos_hoje == 0): ?>
                    <p style="color:orange;">Nenhuma venda registrada hoje.</p>
                <?php else: ?>
                    <p style="color:green;">O dia está produtivo! <?php echo $pedidos_hoje; ?> vendas hoje.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
