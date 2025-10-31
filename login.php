<?php  
session_start();
include "config.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $sql = "SELECT id, nome, email, senha FROM cadastro WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $usuario = mysqli_fetch_assoc($result);
        if ($usuario ['email']&& password_verify ($senha, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario'] = $email;
        if (isset ($_POST['Lembrar'])) {    
            setcookie('usuario_email', $email, time() + (86400 * 30), "/"); 
        }

        } else {
            setcookie('lembrar_email', '', time() - 3600, "/");
        }
        header("Location: painel.php");
        exit();
    } else {
        echo "Email e/ou senha incorreto.";
    }
} else {
        echo "Usuário não encontrado.";
    
        mysqli_close($conn);
}



    exit();
 ?>