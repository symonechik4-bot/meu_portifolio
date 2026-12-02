<?php

// ===========================================
// CONEXÃO COM O BANCO DE DADOS
// ===========================================

// SERVIDOR DO MYSQL

$servidor = "localhost";
$usuario = "root";
$senhaBanco = "";
$banco = "portfolio";

// CRIA A CONEXÃO UTILIZANDO O PDO

try {

    $pdo = new PDO(
        "mysql:host=$servidor;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senhaBanco
    );

// Configura o PDO para mostrar erros

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $erro) {
    die("Erro ao conectar com o banco de dados: " 
    . $erro->getMessage());
}

// ===========================================
// PROCESSAMENTO DO FORMULÁRIO
// ===========================================

$mensagem = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {

// Recebe os dados enviados pelo formulário

    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

 // ===========================================
// VALIDAÇÃO DOS DADOS
// ===========================================

if (
    empty($nome) ||
    empty($email) ||
    empty($senha)) {

    $mensagem = "Por favor, preencha todos os campos.";

} elseif (
    !filter_var(
        $email,
        FILTER_VALIDATE_EMAIL)) {

    $mensagem = "Por favor, insira um endereço de e-mail válido.";

} elseif (
    strlen($senha) < 6) {

    $mensagem = "A senha deve conter pelo menos 6 caracteres.";

} else {

// ===========================================
// VERIFICA SE O EMAIL JÁ EXISTE 
// ===========================================

    $sql = "SELECT id FROM usuarios WHERE email = ?";

    $consulta = $pdo->prepare($sql);

    $consulta->execute([$email]);

// VERIFICAR SE ENCONTROU ALGUM USUÁRIO

    if ($consulta->fetch()) {
        $mensagem = "Este e-mail já está cadastrado.";

    } else {

// ===========================================
// CRIPTOGRAFIA DA SENHA
// ===========================================

// Nunca devemos salvar a senha diretamente no banco. 
// password_hash() cria um hash seguro da senha.

        $senhaHash = password_hash(
            $senha,PASSWORD_DEFAULT);

// ===========================================
// INSERE O USUÁRIO NO BANCO DE DADOS
// ===========================================

        $sql = "INSERT INTO usuarios (nome, email, senha)
                VALUES (?, ?, ?)";

        $consulta = $pdo->prepare($sql);

        $consulta->execute([
            $nome,
            $email,
            $senhaHash
            ]);

        $mensagem = "Cadastro realizado com sucesso!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

<title>Cadastro</title>

<!--Utiliza o mesmo  CSS do Portfólio para manter a consistência visual-->
<link rel="stylesheet" 
    href="style.css"
>
</head>

<body>

    <!-- ===========================================
         CABEÇALHO
    ============================================ -->

    <header>

        <h1>Cadastro</h1>

        <nav>
            <a href="index.html">
                Voltar para o Portfólio
            </a>
        </nav>
    </header>

    <!-- ===========================================
         CONTEÚDO PRINCIPAL
    ============================================ -->

    <main>
        <section>
            <h2>Crie sua conta</h2>

     <!-- ===========================================
              Exibe a mensagem de sucesso ou erro.
     ============================================ -->

        <?php if (!empty($mensagem)) : ?>

            <p>
                <strong>
                    <?php echo htmlspecialchars($mensagem); ?>
                    
                </strong>
            </p>

        <?php endif; ?>

        <!-- ===========================================
             FORMULÁRIO
        ============================================ -->

            <form 
              action="cadastro.php" 
              method="POST"
            >

            <!-- Nome -->

            <p>

                <label for="nome">
                    Nome:
                </label>

                <br>

                <input
                    type="text"
                    id="nome"
                    name="nome"
                    placeholder="Digite seu nome"
                    required
                >                            
            </p>

            <!-- Email -->

            <p>
                <label for="email">
                    Email:
                </label>
                
                <br>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Digite seu email"
                    required
                >
            </p>
                  
            <!-- Senha -->

            <p>

                <label for="senha">
                    Senha:
                </label>

                <br>

                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Digite sua senha"
                    minlength="6"
                    required
                >

            </p>


            <!-- Botão cadastrar-->

            <p>

                <button type="submit">
                    Cadastrar
                </button>

            </p>

        </form>

     </section>

    </main>

    <!-- ===========================================
         RODAPÉ
    ============================================ -->

    <footer>

        <hr>

        <p>
            &copy; 2026 - Desenvolvido por Simone Silva .
        </p>

    </footer>

</body>

</html>