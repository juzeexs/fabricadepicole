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
if(!isset($_SESSION)) {
    session_start();
}

// Se não tiver usuário logado, expulsa para o login
if(!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

include 'conexao.php';
$msg = "";

// --- 1. PROCESSAR FORMULÁRIO (INSERT) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $tipo = $_POST['tipo_cadastro'];
    
    if ($tipo == 'revendedor') {
        // Salvar Revendedor
        $cnpj = $_POST['cnpj'];
        $sql = "INSERT INTO revendedores (nome, cnpj) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $nome, $cnpj);
    } else {
        // Salvar Ingrediente/Embalagem
        $sql = "INSERT INTO ingredientes (nome, categoria) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $nome, $tipo);
    }

    if ($stmt->execute()) {
        $msg = "Cadastro realizado com sucesso!";
    } else {
        $msg = "Erro ao cadastrar: " . $conn->error;
    }
}

// --- 2. BUSCAR DADOS PARA A TABELA (SELECT) ---
$result_rev = $conn->query("SELECT * FROM revendedores ORDER BY id DESC LIMIT 5");
$result_ing = $conn->query("SELECT * FROM ingredientes ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fábrica - Cadastros</title>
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
        <h2>📁 Módulo de Cadastros</h2>
        
        <?php if($msg): ?>
            <div class="alert"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-grid">
                <div class="input-group">
                    <label>Tipo de Cadastro</label>
                    <select name="tipo_cadastro" id="tipo_cadastro" onchange="toggleCampos()">
                        <option value="Ingrediente">Ingrediente Base</option>
                        <option value="Aditivo Nutritivo">Aditivo Nutritivo</option>
                        <option value="Conservante">Conservante</option>
                        <option value="Embalagem">Embalagem</option>
                        <option value="revendedor">Revendedor (Cliente)</option>
                    </select>
                </div>
                <div class="input-group">
                    <label>Nome / Descrição</label>
                    <input type="text" name="nome" required placeholder="Ex: Leite em Pó, Mercado Silva...">
                </div>
                <div class="input-group" id="campo-cnpj" style="display:none;">
                    <label>CNPJ / CPF</label>
                    <input type="text" name="cnpj" placeholder="00.000.000/0001-00">
                </div>
            </div>
            <button type="submit" class="btn btn-success">Salvar Registro</button>
        </form>

        <h3>Registros Recentes</h3>
        <table>
            <thead><tr><th>Categoria</th><th>Nome</th><th>Detalhe</th></tr></thead>
            <tbody>
                <?php while($row = $result_rev->fetch_assoc()): ?>
                    <tr>
                        <td><span class="badge" style="background:#2C3E50">Revendedor</span></td>
                        <td><?php echo htmlspecialchars($row['nome']); ?></td>
                        <td><?php echo htmlspecialchars($row['cnpj']); ?></td>
                    </tr>
                <?php endwhile; ?>

                <?php while($row = $result_ing->fetch_assoc()): ?>
                    <tr>
                        <td><span class="badge badge-ing"><?php echo htmlspecialchars($row['categoria']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['nome']); ?></td>
                        <td class="text-muted">-</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
        function toggleCampos() {
            const tipo = document.getElementById('tipo_cadastro').value;
            document.getElementById('campo-cnpj').style.display = (tipo === 'revendedor') ? 'block' : 'none';
        }
    </script>
</body>
</html>
