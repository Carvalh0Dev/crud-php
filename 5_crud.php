<?php
    //conexão com o mysql
   
    try {
        $dsn = "mysql:host=localhost;dbname=todo_list;charset=utf8";
        $usuario = "root";
        $senha = "cauazin37713770";

        $pdo = new PDO($dsn, $usuario, $senha);
        
       
    }
    catch (PDOException $e) {
        echo "Conexão não realizada!". $e->getMessage();
    }
    //resgate de tarefas
    $sqlSelect = "SELECT * FROM tarefas ORDER BY data_criacao DESC";
    $tarefas = [];
    try {

        $stmnt = $pdo->prepare($sqlSelect);
        $stmnt->execute();
        $tarefas = $stmnt->fetchAll(PDO::FETCH_ASSOC);  

    } catch (PDOException $e) {
        echo "Erro ao buscar tarefas". $e->getMessage();
    }
    //criação da tarefa
    if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST["descricao"])) {

        $descricao = $_POST["descricao"];
        $sqlInsert = "INSERT INTO tarefas (descricao) VALUES (?)";

        try {
            $stmnt_insert = $pdo->prepare($sqlInsert);
            $stmnt_insert->execute([$descricao]);

            header("Location: ". $_SERVER['PHP_SELF']);
            exit;
        } catch (PDOException $e) {
            echo "Erro ao inserir a tarefa ". $e->getMessage();

        }
    }
    //exclusão das tarefas
    if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);  

        $sqlDelete = "DELETE FROM tarefas WHERE id = ?";

        try {
            $stmnt_delete = $pdo->prepare($sqlDelete);
            $stmnt_delete->execute([$id]);
            header("Location: ". $_SERVER['PHP_SELF']);
            exit;
        } catch (PDOException $e) {
            echo 'Ação excluir, não executada'. $e->getMessage();
        }
    }
   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoList</title>
</head>
<body>
    <h1>To do List</h1>
    <form action="5_crud.php" method="POST" name = "descricao" required>
        <input type="text" name = "descricao" placeholder="Descrição da Tarefa">
        <button type="submit">Adicionar</button>
    </form>
    <h2>Suas tarefas:</h2>
    <?php if (!empty($tarefas)): ?>
        <h1>Exibir Lista</h1>
        <ul>
            <?php foreach ($tarefas as $tarefa): ?>
                <li> 
                    <?php echo htmlspecialchars($tarefa['descricao']); ?>
                    <a 
                        href="5_crud.php?delete=<?php echo $tarefa['id'] ?>">
                        Excluir
                    </a>
            </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Não há tarefas</p>
    <?php endif; ?>

</body>
</html>