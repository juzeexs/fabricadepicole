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

// --- FUNÇÃO "LIMPA NÚMERO" ---
// Transforma "1.500,50" (BR) em "1500.50" (EUA/Banco) para não dar erro na conta
function limpar_numero($valor) {
    // 1. Remove o ponto de milhar (Ex: 1.000 -> 1000)
    $valor = str_replace('.', '', $valor);
    // 2. Troca vírgula por ponto decimal (Ex: 2,50 -> 2.50)
    $valor = str_replace(',', '.', $valor);
    return (float)$valor; // Garante que seja um número válido
}

// --- PROCESSAR FORMULÁRIOS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $acao = $_POST['acao'];

    // 1. Cadastrar Nova Receita (Sabor)
    if ($acao == 'novo_picole') {
        $sabor = $_POST['sabor'];
        $tipo = $_POST['tipo'];
        $ingr = $_POST['ingredientes_desc'];
        
        // APLICA A LIMPEZA NO PREÇO AQUI
        $preco = limpar_numero($_POST['preco']);

        $stmt = $conn->prepare("INSERT INTO sabores (nome, tipo, preco, ingredientes_desc) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $sabor, $tipo, $preco, $ingr);
        
        if($stmt->execute()) $msg = "Receita salva! Preço registrado: R$ " . number_format($preco, 2, ',', '.');
        else $msg = "Erro: " . $conn->error;
    }

    // 2. Registrar Lote de Produção
    if ($acao == 'registrar_lote') {
        $id_sabor = $_POST['id_sabor'];
        
        // Aplica a limpeza também na quantidade (caso digitem 1.000 picolés)
        $qtd = limpar_numero($_POST['qtd']);

        $stmt = $conn->prepare("INSERT INTO producao (id_sabor, quantidade, data_producao) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $id_sabor, $qtd); // 'i' para inteiro

        if($stmt->execute()) $msg = "Lote de ".number_format($qtd,0,',','.')." unid. registrado!";
        else $msg = "Erro: " . $conn->error;
    }
}

$sabores_result = $conn->query("SELECT * FROM sabores");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fábrica - Produção</title>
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
        <?php if($msg): ?>
            <div class="alert"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #eee;">
            <h3 style="margin-top:0">1. Nova Receita de Picolé</h3>
            <form method="POST">
                <input type="hidden" name="acao" value="novo_picole">
                <div class="form-grid">
                    <div class="input-group">
                        <label>Sabor</label>
                        <input type="text" name="sabor" required placeholder="Ex: Chocolate Belga">
                    </div>
                    <div class="input-group">
                        <label>Tipo Base</label>
                        <select name="tipo">
                            <option value="Ao Leite">Ao Leite</option>
                            <option value="À Base de Água">À Base de Água (Sorbet)</option>
                            <option value="Diet/Zero">Diet / Zero</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label>Preço Unitário (R$)</label>
                        <input type="number" step="0.01" name="preco" required>
                    </div>
                </div>
                <div class="input-group" style="margin-bottom: 15px;">
                    <label>Composição (Ingredientes)</label>
                    <input type="text" name="ingredientes_desc" placeholder="Ex: Leite, Açúcar..." required>
                </div>
                <button type="submit" class="btn btn-success">Salvar Receita</button>
            </form>
        </div>

        <h3 style="border-top: 2px dashed #ddd; padding-top: 1rem;">2. Registrar Produção (Lote)</h3>
        <form method="POST">
            <input type="hidden" name="acao" value="registrar_lote">
            <div class="form-grid">
                <div class="input-group">
                    <label>Selecione o Sabor</label>
                    <select name="id_sabor" required>
                        <option value="">-- Escolha --</option>
                        <?php 
                        if ($sabores_result->num_rows > 0) {
                            while($sabor = $sabores_result->fetch_assoc()) {
                                echo "<option value='".$sabor['id']."'>".$sabor['nome']." (".$sabor['tipo'].")</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="input-group">
                    <label>Quantidade Produzida</label>
                    <input type="number" name="qtd" required placeholder="Ex: 500">
                </div>
            </div>
            <button type="submit" class="btn" style="background: var(--dark); color: white;">Gerar Lote</button>
        </form>
    </div>
</body>
</html>