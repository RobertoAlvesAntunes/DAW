<?php

$servidor = "localhost";
$username = "root";
$senha = "";
$database = "faeterj3dawmanha";

$conn = new mysqli($servidor, $username, $senha, $database);

if ($conn->connect_error)
{
    die("Conexao falhou, avise o administrador do sistema");
}

$retorno = array();

if ($_SERVER["REQUEST_METHOD"] == "GET")
{
    $acao = $_GET["acao"];

    if ($acao == "incluir")
    {
        $IDcliente = $conn->real_escape_string($_GET["IDcliente"]);
        $nome = $conn->real_escape_string($_GET["nome"]);
        $email = $conn->real_escape_string($_GET["email"]);
        $documento = $conn->real_escape_string($_GET["documento"]);

        $comandoSQL = "INSERT INTO `cliente`(`IDcliente`, `nome`, `email`, `documento`) VALUES ('$IDcliente','$nome','$email','$documento')";
        $resultado = $conn->query($comandoSQL);

        if ($resultado)
        {
            $retorno["msg"] = "Cliente incluído com sucesso!!!";
        }
        else
        {
            $retorno["msg"] = "Erro ao incluir o cliente.";
        }
    }
    else if ($acao == "buscar")
    {
        $IDcliente = $conn->real_escape_string($_GET["IDcliente"]);

        $comandoSQL = "SELECT * FROM `cliente` WHERE `IDcliente` = '$IDcliente'";
        $resultado = $conn->query($comandoSQL);

        if ($resultado->num_rows > 0)
        {
            $linha = $resultado->fetch_assoc();

            $retorno["encontrou"] = "sim";
            $retorno["IDcliente"] = $linha["IDcliente"];
            $retorno["nome"] = $linha["nome"];
            $retorno["email"] = $linha["email"];
            $retorno["documento"] = $linha["documento"];
        }
        else
        {
            $retorno["encontrou"] = "nao";
        }
    }
    else if ($acao == "salvar")
    {
        $IDcliente = $conn->real_escape_string($_GET["IDcliente"]);
        $nome = $conn->real_escape_string($_GET["nome"]);
        $email = $conn->real_escape_string($_GET["email"]);
        $documento = $conn->real_escape_string($_GET["documento"]);

        $comandoSQL = "UPDATE `cliente` SET `nome` = '$nome', `email` = '$email', `documento` = '$documento' WHERE `IDcliente` = '$IDcliente'";
        $resultado = $conn->query($comandoSQL);

        if ($resultado)
        {
            $retorno["msg"] = "Cliente alterado com sucesso!!!";
        }
        else
        {
            $retorno["msg"] = "Erro ao alterar o cliente.";
        }
    }
    else if ($acao == "excluir")
    {
        $IDcliente = $conn->real_escape_string($_GET["IDcliente"]);
        $ok = true;

        $comandoSQL = "DELETE FROM `reserva` WHERE `IDcliente` = '$IDcliente'";
        $resultado = $conn->query($comandoSQL);

        if (!$resultado)
        {
            $ok = false;
        }

        $comandoSQL = "DELETE FROM `cliente` WHERE `IDcliente` = '$IDcliente'";
        $resultado = $conn->query($comandoSQL);

        if (!$resultado)
        {
            $ok = false;
        }

        if ($ok)
        {
            $retorno["msg"] = "Cliente e reservas excluídos com sucesso!!!";
        }
        else
        {
            $retorno["msg"] = "Erro ao excluir o cliente.";
        }
    }
    else if ($acao == "listar")
    {
        $comandoSQL = "SELECT * FROM `cliente`";
        $resultado = $conn->query($comandoSQL);

        while ($linha = $resultado->fetch_assoc())
        {
            $retorno[] = $linha;
        }
    }
}

echo json_encode($retorno);

?>