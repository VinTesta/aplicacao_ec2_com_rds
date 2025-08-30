<?php
define('DB_SERVER', 'tutorial-db-instance.cwmpwijcc7kh.us-east-1.rds.amazonaws.com');
define('DB_USERNAME', 'tutorial_user');
define('DB_PASSWORD', 'senha123');
define('DB_DATABASE', 'sample');

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nome']) && isset($_POST['preco'])) {
    $nome = $conn->real_escape_string($_POST['nome']);
    $preco = $conn->real_escape_string($_POST['preco']);

    if (!empty($nome) && is_numeric($preco)) {
        $sql = "INSERT INTO produtos (nome, preco) VALUES ('$nome', '$preco')";
        if ($conn->query($sql) === TRUE) {
            $message = "Novo produto cadastrado com sucesso!";
        } else {
            $message = "Erro ao cadastrar produto: " . $conn->error;
        }
    } else {
        $message = "Por favor, preencha o nome e um preço válido.";
    }
}

$result = $conn->query("SELECT id, nome, preco, data_criacao FROM produtos ORDER BY data_criacao DESC");

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Produtos</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; padding: 20px; max-width: 800px; margin: auto; }
        h1, h2 { color: #333; }
        form { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        input[type="text"], input[type="number"] { width: calc(100% - 22px); padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; }
        input[type="submit"] { background: #007bff; color: white; padding: 10px 15px; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .message { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

    <h1>Gerenciador de Produtos</h1>

    <h2>Cadastrar Novo Produto</h2>
    <?php if (!empty($message)): ?>
        <div class="message <?php echo strpos($message, 'sucesso') !== false ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    <form action="index.php" method="post">
        <label for="nome">Nome do Produto:</label><br>
        <input type="text" id="nome" name="nome" required><br>
        <label for="preco">Preço (R$):</label><br>
        <input type="number" id="preco" name="preco" step="0.01" required><br><br>
        <input type="submit" value="Cadastrar Produto">
    </form>

    <h2>Produtos Cadastrados</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço (R$)</th>
                <th>Data de Criação</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['nome']); ?></td>
                        <td><?php echo number_format($row['preco'], 2, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($row['data_criacao']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Nenhum produto encontrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

<?php
$conn->close();
?>
