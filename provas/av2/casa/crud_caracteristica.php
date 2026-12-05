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
        $IDcaracteristica = $conn->real_escape_string($_GET["IDcaracteristica"]);
        $IDcama = $conn->real_escape_string($_GET["IDcama"]);
        $IDquarto = $conn->real_escape_string($_GET["IDquarto"]);
        $nome = $conn->real_escape_string($_GET["nome"]);
        $descricao = $conn->real_escape_string($_GET["descricao"]);

        $comandoSQL = "SELECT * FROM `cama` WHERE `IDcama` = '$IDcama'";
        $resultado = $conn->query($comandoSQL);

        if ($resultado->num_rows == 0)
        {
            $retorno["msg"] = "Cama não encontrada.";
        }
        else
        {
            $cama = $resultado->fetch_assoc();

            if ($cama["IDquarto"] != $IDquarto)
            {
                $retorno["msg"] = "Esta cama não pertence ao quarto informado.";
            }
            else
            {
                $comandoSQL = "INSERT INTO `caracteristica`(`IDcaracteristica`, `IDcama`, `IDquarto`, `nome`, `descricao`) VALUES ('$IDcaracteristica','$IDcama','$IDquarto','$nome','$descricao')";
                $resultado = $conn->query($comandoSQL);

                if ($resultado)
                {
                    $retorno["msg"] = "Característica incluída com sucesso!!!";
                }
                else
                {
                    $retorno["msg"] = "Erro ao incluir a característica.";
                }
            }
        }
    }
    else if ($acao == "buscar")
    {
        $IDcaracteristica = $conn->real_escape_string($_GET["IDcaracteristica"]);

        $comandoSQL = "SELECT * FROM `caracteristica` WHERE `IDcaracteristica` = '$IDcaracteristica'";
        $resultado = $conn->query($comandoSQL);

        if ($resultado->num_rows > 0)
        {
            $linha = $resultado->fetch_assoc();

            $retorno["encontrou"] = "sim";
            $retorno["IDcaracteristica"] = $linha["IDcaracteristica"];
            $retorno["nome"] = $linha["nome"];
            $retorno["descricao"] = $linha["descricao"];
        }
        else
        {
            $retorno["encontrou"] = "nao";
        }
    }
    else if ($acao == "salvar")
    {
        $IDcaracteristica = $conn->real_escape_string($_GET["IDcaracteristica"]);
        $nome = $conn->real_escape_string($_GET["nome"]);
        $descricao = $conn->real_escape_string($_GET["descricao"]);

        $comandoSQL = "UPDATE `caracteristica` SET `nome` = '$nome', `descricao` = '$descricao' WHERE `IDcaracteristica` = '$IDcaracteristica'";
        $resultado = $conn->query($comandoSQL);

        if ($resultado)
        {
            $retorno["msg"] = "Característica alterada com sucesso!!!";
        }
        else
        {
            $retorno["msg"] = "Erro ao alterar a característica.";
        }
    }
    else if ($acao == "excluir")
    {
        $IDcaracteristica = $conn->real_escape_string($_GET["IDcaracteristica"]);

        $comandoSQL = "DELETE FROM `caracteristica` WHERE `IDcaracteristica` = '$IDcaracteristica'";
        $resultado = $conn->query($comandoSQL);

        if ($resultado)
        {
            $retorno["msg"] = "Característica excluída com sucesso!!!";
        }
        else
        {
            $retorno["msg"] = "Erro ao excluir a característica.";
        }
    }
    else if ($acao == "listar")
    {
        $comandoSQL = "SELECT * FROM `caracteristica`";
        $resultado = $conn->query($comandoSQL);

        while ($linha = $resultado->fetch_assoc())
        {
            $retorno[] = $linha;
        }
    }
}

echo json_encode($retorno);

?>