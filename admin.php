<?php

// ===========================================
// ÁREA DO ADMINISTRADOR
// ===========================================
//
// ESTA PÁGINA PERMITE AO ADMINISTRADOR
//
//1. FAZER LOGIN
//2. VISUALIZAR USUÁRIOS
//3. EDITAR USUÁRIOS
//4. SALVAR ALTERAÇÕES
//5. EXCLUIR USUÁRIOS
// ===========================================

// INICAR SESSÃO
session_start();

//CONEXÃO COM O BANCO DE DADOS
$servidor = "localhost";
$usuario = "root";
$senhaBanco = "";
$banco = "portfolio";

try {
    // cria a conexão utilizando o PDO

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

// caso aconteça algum erro na conexão
    die("Erro ao conectar com o banco de dados: " 
    . $erro->getMessage());
}

// ===========================================
// DADOS DO ADMINISTRADOR
// ===========================================

$admin_usuario = "admin";
$admin_senha = "123456";

// VERIÁVEL PARA MOSTAR MENSAGENS
$mensagem = "";

// ===========================================
// LOGIN DO ADMINISTRADOR
// ===========================================

if (isset($_POST["entrar"])) {

    $login = $_POST["login"] ?? "";

    $senha = $_POST["senha_admin"] ?? "";

// ===========================================
//  VERIFICAR SE OS DADOS ESTÃO CORRETOS
// ===========================================

    if (
        $login === $admin_usuario &&
        $senha === $admin_senha) {

// ===========================================
// CRIAR UMA VARIÁVEL DE SESSÃO
// ===========================================
        $_SESSION["administrador_logado"] = true;
      
    } else {
// LOGIN OU SENHA INCORRETOS
        $mensagem = "Usuário ou senha do administrador inválidos.";
    }
}

// ===========================================
// SAIR DO ADMINISTRADOR
// ===========================================

if (isset($_GET["sair"])) {

// DESTRÓI A SESSÃO
    session_destroy();
// VOLTAR PARA A PÁGINA DE LOGIN
    header("Location: admin.php");
    exit();
}

// ===========================================
// EXCLUIR USUÁRIO
// ===========================================

if (isset($_GET["excluir"]) && 
    isset($_SESSION["administrador_logado"]
)) {

// RECEBE O ID ENVIADO PELA URL
    $id =filter_input(INPUT_GET, "excluir", FILTER_VALIDATE_INT);

//  VERIFICA SE O ID É VÁLIDO
    if ($id) {

// ===========================================
// DELETE
// ===========================================

        $consulta = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");

// EXECUTA O DELETE
        $consulta->execute([$id]);

// MOSTRAR MENSAGEM
        $mensagem = "Usuário excluído com sucesso.";
    }
}

// ===========================================
// SALVAR ALTERAÇÕES DO USUÁRIO
// ===========================================
if (isset($_POST["salvar"]) && 
    isset($_SESSION["administrador_logado"])
) {

// RECEBE O ID 
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

// RECEBE O NOVO NOME 
    $nome = trim($_POST["nome"] ?? "");
    
// RECEBE O NOVO EMAIL
    $email = trim($_POST["email"] ?? "");

// ===========================================
// VALIDAÇÃO
// ===========================================
    if (
        !$id ||
        empty($nome) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $mensagem = "Informe um ID, nome e e-mail válidos.";

    } else {
      try {
            
// ===========================================
// UPDATE
// ===========================================
        $consulta = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");

// EXECUTA O UPDATE
        $consulta->execute([
        $nome, 
        $email, 
        $id
    ]);

// MENSAGEM DE SUCESSO
        $mensagem = "Dados atualizados com sucesso.";

        } catch (PDOException $erro) {
 
// Caso o e-mail já pertença a outro usuário

        $mensagem = "Não foi possível salvar. O e-mail informado já está cadastrado.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>

    <!-- Utiliza o mesmo CSS do projeto -->

    <link rel="stylesheet"
          href="style.css">
</head>
<body>

<!--===========================================
CABEÇALHO DO ADMINISTRADOR
============================================-->

<header>
    <h1>Área do Administrador</h1>
    <nav>
<!-- VOLTAR PARA O PORTFÓLIO -->
    <a href="index.html">Voltar para o Portfólio</a>
   
    <?php if (
        isset(
            $_SESSION["administrador_logado"]
        )
    ): ?>

        |

<!-- LINK PARA SAIR -->

    <a href="admin.php?sair=1">
        Sair
    </a>
        <?php endif; ?>
    </nav>
</header>
<main>
<section>

<?php

//===========================================
//    VERIFICA SE O ADMINISTRADOR ESTÁ LOGADO
//============================================

    if(
    !isset(
      $_SESSION["administrador_logado"]
    )
):

?>

<!--===========================================
    TELA DE LOGIN
============================================-->

<h2>Login do Administrador</h2>

        <!-- MOSTRAR MENSAGEM DE ERRO -->
        <?php if (!empty($mensagem)): ?>
            <p>
                <strong>
                    <?php echo htmlspecialchars($mensagem); ?>
                </strong>
            </p>
        <?php endif; ?>

<!--===========================================
    FORMULÁRIO DE LOGIN
============================================-->
<form
    method="POST"
    action="admin.php">

<!-- USUÁRIO -->

    <P>
        <label for="login">
            Usuário:
        </label>

    <br>
    <input
        type="text"
        id="login"
        name="login"
        required
    >
    </p>

<!-- SENHA -->

    <p>
        <label for="senha-admin">
        Senha:
    </label>

    <br>

    <input
    type="password"
    id="senha_admin"
    name="senha_admin"
    requered
    >
    </p>

<!-- BOTÃO ENTRAR -->

    <p>
        <button
        type="submit"
        name="entrar"
        >
        Entrar
    </button>
    </p>
</form>

<!--===========================================
    DADOS PARA TESTE
============================================-->
    <p>
        <small>
            Projeto didádico:
            <br>
            Usuário:
            <strong>admin</strong>
            <br>
            Senha:
            <strong>123456</strong>
        </small>
    </p>

<?php else: ?>

<!--===========================================
    ÁREA INTERNA DO ADMINISTRADOR
============================================-->
    <h2>
        Usuários cadastrados
    </h2>

<!--===========================================
    MOSTRAR MENSAGEM DE SUCESSO OU ERRO
============================================-->

<?php if (!empty($mensagem)): ?>
    <p>
        <strong>
            <?=
            htmlspecialchars($mensagem)
            ?>
        </strong>
    </p>

<?php endif; ?>

<?php

// ==============================================
// SELECT
// ==============================================

$consulta =

    $pdo->query(
        "SELECT id, nome, email, data_cadastro
        FROM usuarios
        ORDER BY id DESC"
    );

// TRANSFORMA OS RESULTADOS EM UM ARRAY

    $usuarios = 
    $consulta->fetchAll(PDO::FETCH_ASSOC
);

?>

<!--===========================================
    VERIFICA SE EXISTEM USUÁRIOS
============================================-->

<?php if (count($usuarios) === 0): ?>
    <p>
        Nenhum usuário cadastrado.
    </p>

<?php else: ?>

<!--===========================================
    TABELA DE USUÁRIOS
============================================-->

<table class="tabela-admin">
    
<!-- CABEÇALHO DA TABELA -->

    <thead>
<tr>
         <th>
            ID
        </th>

        <th>
            Nome
        </th>

        <th>
            E-mail
        </th>

        <th>
            Data
        </th>

        <th>
            Ações
        </th>
</tr>
</thead>

<!-- CORPO DA TABELA -->

    <tbody>

    <?php foreach (
        $usuarios as $u
    ): ?>

    <tr>

<!--===========================================
    FORMULÁRIO DE EDIÇÕES
============================================-->
    <form
    method="POST"
    action="admin.php"
    >

<!-- ID -->
    <td>
        <?=
        (int)$u["id"]
        ?>

<!-- O ID FICA ESCONDIDO, MAS SERÁ ENVIADO PARA O PHP -->

        <input
        type="hidden"
        name="id"
        value="<?=
        (int)$u["id"]
        ?>"
        >

    </td>

<!-- NOME  -->
    <td>
        <input
        type="text"
        name="nome"
        value="<?=
        htmlspecialchars(
        $u["nome"]
        )
        ?>"
        requered
        >

    </td>

<!--   E-MAIL -->

    <td>
        <input
        type="email"
        name="email"
        value="<?=
        htmlspecialchars(
            $u["email"]
        )
        ?>"
        requered
        >

    </td>

<!--   DATA DE CADASTRO -->

    <td>
        <?=
        htmlspecialchars(
            $u["data_cadastro"]
        )
        ?>
    </td>

<!--===========================================
    BOTÕES
============================================-->

    <td class="acoes">

<!-- BOTÃO SALVAR -->

    <button
    class="btn-salvar"
    type="submit"
    name="salvar"
    >
    Salvar
    </button>

<!-- BOTÃO DE EXCLUIR -->

    <a
    href="admin.php?excluir=<?=
    (int)$u["id"]
    ?>"
    onclick="
    return confirm(
    'Tem certeza que deseja excluir este usuário?'
    );
    "
    >

    <button
    class="btn-excluir"
    type="button"
    >
    Excluir
    </button>

    </a>

    </td>
    </form>
    </tr>

    <?php endforeach; ?>
</tbody>
</table>
    <?php endif; ?>
    <?php endif; ?>
</section>
</main>

<!--===========================================
    RODAPÉ
============================================-->

    <footer>
    <hr>
    <p>
     &copy;2026 - Desenvolvido por Simone Silva 
    </p>
</footer>

</body>
</html>