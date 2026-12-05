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
        $IDcama = $conn->real_escape_string($_GET["IDcama"]);
        $IDquarto = $conn->real_escape_string($_GET["IDquarto"]);
        $numero = $conn->real_escape_string($_GET["numero"]);
        $posicao = $conn->real_escape_string($_GET["posicao"]);

        if ($IDcama == "" || $IDquarto == "" || $numero == "")
        {
            $retorno["msg"] = "Preencha IDcama, IDquarto e número da cama.";
        }
        else if ($posicao != "superior" && $posicao != "inferior" && $posicao != "solteiro")
        {
            $retorno["msg"] = "Posição inválida. Use superior, inferior ou solteiro.";
        }
        else
        {
            $comandoSQL = "SELECT * FROM `quarto` WHERE `IDquarto` = '$IDquarto'";
            $resultado = $conn->query($comandoSQL);

            if ($resultado->num_rows == 0)
            {
                $retorno["msg"] = "Quarto não encontrado.";
            }
            else
            {
                $quarto = $resultado->fetch_assoc();

                $comandoSQL = "SELECT * FROM `cama` WHERE `IDquarto` = '$IDquarto'";
                $resultado = $conn->query($comandoSQL);

                if ($resultado->num_rows >= $quarto["capacidade"])
                {
                    $retorno["msg"] = "O quarto já está com todas as vagas cadastradas.";
                }
                else
                {
                    $comandoSQL = "INSERT INTO `cama`(`IDcama`, `IDquarto`, `numero`, `posicao`) VALUES ('$IDcama','$IDquarto','$numero','$posicao')";
                    $resultado = $conn->query($comandoSQL);

                    if ($resultado)
                    {
                        $retorno["msg"] = "Cama incluída com sucesso!!!";
                    }
                    else
                    {
                        $retorno["msg"] = "Erro ao incluir a cama.";
                    }
                }
            }
        }
    }
    else if ($acao == "buscar")
    {
        $IDcama = $conn->real_escape_string($_GET["IDcama"]);

        $comandoSQL = "SELECT * FROM `cama` WHERE `IDcama` = '$IDcama'";
        $resultado = $conn->query($comandoSQL);

        if ($resultado->num_rows > 0)
        {
            $linha = $resultado->fetch_assoc();

            $retorno["encontrou"] = "sim";
            $retorno["IDcama"] = $linha["IDcama"];
            $retorno["numero"] = $linha["numero"];
            $retorno["posicao"] = $linha["posicao"];
        }
        else
        {
            $retorno["encontrou"] = "nao";
        }
    }
    else if ($acao == "salvar")
    {
        $IDcama = $conn->real_escape_string($_GET["IDcama"]);
        $numero = $conn->real_escape_string($_GET["numero"]);
        $posicao = $conn->real_escape_string($_GET["posicao"]);

        if ($numero == "")
        {
            $retorno["msg"] = "Preencha o número da cama.";
        }
        else if ($posicao != "superior" && $posicao != "inferior" && $posicao != "solteiro")
        {
            $retorno["msg"] = "Posição inválida. Use superior, inferior ou solteiro.";
        }
        else
        {
            $comandoSQL = "UPDATE `cama` SET `numero` = '$numero', `posicao` = '$posicao' WHERE `IDcama` = '$IDcama'";
            $resultado = $conn->query($comandoSQL);

            if ($resultado)
            {
                $retorno["msg"] = "Cama alterada com sucesso!!!";
            }
            else
            {
                $retorno["msg"] = "Erro ao alterar a cama.";
            }
        }
    }
    else if ($acao == "excluir")
    {
        $IDcama = $conn->real_escape_string($_GET["IDcama"]);
        $ok = true;

        $comandoSQL = "DELETE FROM `reserva` WHERE `IDcama` = '$IDcama'";
        $resultado = $conn->query($comandoSQL);

        if (!$resultado)
        {
            $ok = false;
        }

        $comandoSQL = "DELETE FROM `caracteristica` WHERE `IDcama` = '$IDcama'";
        $resultado = $conn->query($comandoSQL);

        if (!$resultado)
        {
            $ok = false;
        }

        $comandoSQL = "DELETE FROM `cama` WHERE `IDcama` = '$IDcama'";
        $resultado = $conn->query($comandoSQL);

        if (!$resultado)
        {
            $ok = false;
        }

        if ($ok)
        {
            $retorno["msg"] = "Cama, características e reservas excluídas com sucesso!!!";
        }
        else
        {
            $retorno["msg"] = "Erro ao excluir a cama.";
        }
    }
    else if ($acao == "listar")
    {
        // sim = só quartos com banheiro, nao = só quartos sem banheiro, vazio = todos
        $banheiro = $conn->real_escape_string($_GET["banheiro"]);

        $comandoSQL = "SELECT * FROM `cama`";
        $resultado = $conn->query($comandoSQL);

        while ($linha = $resultado->fetch_assoc())
        {
            $IDquarto = $linha["IDquarto"];
            $IDcama = $linha["IDcama"];

            $comandoSQL = "SELECT * FROM `quarto` WHERE `IDquarto` = '$IDquarto'";
            $resultadoQuarto = $conn->query($comandoSQL);

            $capacidade = "";
            $temBanheiro = "";

            if ($resultadoQuarto->num_rows > 0)
            {
                $quarto = $resultadoQuarto->fetch_assoc();
                $capacidade = $quarto["capacidade"];
                $temBanheiro = $quarto["banheiro"];
            }

            if ($banheiro == "" || $banheiro == $temBanheiro)
            {
                $comandoSQL = "SELECT * FROM `caracteristica` WHERE `IDcama` = '$IDcama'";
                $resultadoCaract = $conn->query($comandoSQL);

                $caracteristicas = "";

                while ($caract = $resultadoCaract->fetch_assoc())
                {
                    if ($caracteristicas != "")
                    {
                        $caracteristicas = $caracteristicas . ", ";
                    }

                    $caracteristicas = $caracteristicas . $caract["descricao"];
                }

                $linha["capacidade"] = $capacidade;
                $linha["banheiro"] = $temBanheiro;
                $linha["caracteristicas"] = $caracteristicas;

                $retorno[] = $linha;
            }
        }
    }
}

echo json_encode($retorno);

?>