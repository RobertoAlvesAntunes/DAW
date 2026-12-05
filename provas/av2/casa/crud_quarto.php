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
        $IDquarto = $conn->real_escape_string($_GET["IDquarto"]);
        $nome = $conn->real_escape_string($_GET["nome"]);
        $capacidade = $conn->real_escape_string($_GET["capacidade"]);
        $banheiro = $conn->real_escape_string($_GET["banheiro"]);
        $diaria = $conn->real_escape_string($_GET["diaria"]);
        $descricao = $conn->real_escape_string($_GET["descricao"]);

        if ($IDquarto == "" || $nome == "" || $diaria == "")
        {
            $retorno["msg"] = "Preencha IDquarto, nome e diária.";
        }
        else if ($capacidade != 4 && $capacidade != 8 && $capacidade != 12)
        {
            $retorno["msg"] = "Capacidade inválida. Use 4, 8 ou 12 vagas.";
        }
        else if (($capacidade == 8 && $banheiro != "nao") || (($capacidade == 4 || $capacidade == 12) && $banheiro != "sim"))
        {
            $retorno["msg"] = "Quartos de 4 e 12 vagas têm banheiro (sim) e o de 8 vagas não (nao).";
        }
        else
        {
            $comandoSQL = "INSERT INTO `quarto`(`IDquarto`, `nome`, `capacidade`, `banheiro`, `diaria`, `descricao`) VALUES ('$IDquarto','$nome','$capacidade','$banheiro','$diaria','$descricao')";
            $resultado = $conn->query($comandoSQL);

            if ($resultado)
            {
                $retorno["msg"] = "Quarto incluído com sucesso!!!";
            }
            else
            {
                $retorno["msg"] = "Erro ao incluir o quarto.";
            }
        }
    }
    else if ($acao == "buscar")
    {
        $IDquarto = $conn->real_escape_string($_GET["IDquarto"]);

        $comandoSQL = "SELECT * FROM `quarto` WHERE `IDquarto` = '$IDquarto'";
        $resultado = $conn->query($comandoSQL);

        if ($resultado->num_rows > 0)
        {
            $linha = $resultado->fetch_assoc();

            $retorno["encontrou"] = "sim";
            $retorno["IDquarto"] = $linha["IDquarto"];
            $retorno["nome"] = $linha["nome"];
            $retorno["capacidade"] = $linha["capacidade"];
            $retorno["banheiro"] = $linha["banheiro"];
            $retorno["diaria"] = $linha["diaria"];
            $retorno["descricao"] = $linha["descricao"];
        }
        else
        {
            $retorno["encontrou"] = "nao";
        }
    }
    else if ($acao == "salvar")
    {
        $IDquarto = $conn->real_escape_string($_GET["IDquarto"]);
        $nome = $conn->real_escape_string($_GET["nome"]);
        $capacidade = $conn->real_escape_string($_GET["capacidade"]);
        $banheiro = $conn->real_escape_string($_GET["banheiro"]);
        $diaria = $conn->real_escape_string($_GET["diaria"]);
        $descricao = $conn->real_escape_string($_GET["descricao"]);

        if ($nome == "" || $diaria == "")
        {
            $retorno["msg"] = "Preencha nome e diária.";
        }
        else if ($capacidade != 4 && $capacidade != 8 && $capacidade != 12)
        {
            $retorno["msg"] = "Capacidade inválida. Use 4, 8 ou 12 vagas.";
        }
        else if (($capacidade == 8 && $banheiro != "nao") || (($capacidade == 4 || $capacidade == 12) && $banheiro != "sim"))
        {
            $retorno["msg"] = "Quartos de 4 e 12 vagas têm banheiro (sim) e o de 8 vagas não (nao).";
        }
        else
        {
            $comandoSQL = "UPDATE `quarto` SET `nome` = '$nome', `capacidade` = '$capacidade', `banheiro` = '$banheiro', `diaria` = '$diaria', `descricao` = '$descricao' WHERE `IDquarto` = '$IDquarto'";
            $resultado = $conn->query($comandoSQL);

            if ($resultado)
            {
                $retorno["msg"] = "Quarto alterado com sucesso!!!";
            }
            else
            {
                $retorno["msg"] = "Erro ao alterar o quarto.";
            }
        }
    }
    else if ($acao == "excluir")
    {
        $IDquarto = $conn->real_escape_string($_GET["IDquarto"]);
        $ok = true;

        $comandoSQL = "SELECT * FROM `cama` WHERE `IDquarto` = '$IDquarto'";
        $resultado = $conn->query($comandoSQL);

        while ($linha = $resultado->fetch_assoc())
        {
            $IDcama = $linha["IDcama"];

            $comandoSQL = "DELETE FROM `reserva` WHERE `IDcama` = '$IDcama'";
            $resultadoDel = $conn->query($comandoSQL);

            if (!$resultadoDel)
            {
                $ok = false;
            }
        }

        $comandoSQL = "DELETE FROM `caracteristica` WHERE `IDquarto` = '$IDquarto'";
        $resultado = $conn->query($comandoSQL);

        if (!$resultado)
        {
            $ok = false;
        }

        $comandoSQL = "DELETE FROM `cama` WHERE `IDquarto` = '$IDquarto'";
        $resultado = $conn->query($comandoSQL);

        if (!$resultado)
        {
            $ok = false;
        }

        $comandoSQL = "DELETE FROM `quarto` WHERE `IDquarto` = '$IDquarto'";
        $resultado = $conn->query($comandoSQL);

        if (!$resultado)
        {
            $ok = false;
        }

        if ($ok)
        {
            $retorno["msg"] = "Quarto, vagas, características e reservas excluídos com sucesso!!!";
        }
        else
        {
            $retorno["msg"] = "Erro ao excluir o quarto.";
        }
    }
    else if ($acao == "listar")
    {
        $comandoSQL = "SELECT * FROM `quarto`";
        $resultado = $conn->query($comandoSQL);

        while ($linha = $resultado->fetch_assoc())
        {
            $retorno[] = $linha;
        }
    }
}

echo json_encode($retorno);

?>