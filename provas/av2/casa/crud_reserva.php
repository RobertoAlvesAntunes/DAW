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

    if ($acao == "listar")
    {
        $IDcliente = $conn->real_escape_string($_GET["IDcliente"]);

        $comandoSQL = "SELECT * FROM `reserva`";

        if ($IDcliente != "")
        {
            $comandoSQL = $comandoSQL . " WHERE `IDcliente` = '$IDcliente'";
        }

        $resultado = $conn->query($comandoSQL);

        while ($linha = $resultado->fetch_assoc())
        {
            $retorno[] = $linha;
        }
    }
    else if ($acao == "cancelar")
    {
        $IDreserva = $conn->real_escape_string($_GET["IDreserva"]);

        $comandoSQL = "SELECT * FROM `reserva` WHERE `IDreserva` = '$IDreserva'";
        $resultado = $conn->query($comandoSQL);

        if ($resultado->num_rows == 0)
        {
            $retorno["msg"] = "Reserva não encontrada.";
        }
        else
        {
            $linha = $resultado->fetch_assoc();

            if ($linha["status"] == "cancelada")
            {
                $retorno["msg"] = "Esta reserva já está cancelada.";
            }
            else
            {
                // dias que faltam para a entrada (86400 segundos = 1 dia)
                $faltam = (strtotime($linha["entrada"]) - strtotime(date("Y-m-d"))) / 86400;

                if ($faltam < 3)
                {
                    $retorno["msg"] = "Cancelamento permitido somente até 3 dias antes do início do período.";
                }
                else
                {
                    $comandoSQL = "UPDATE `reserva` SET `status` = 'cancelada' WHERE `IDreserva` = '$IDreserva'";
                    $resultado = $conn->query($comandoSQL);

                    if ($resultado)
                    {
                        $retorno["msg"] = "Reserva cancelada com sucesso!!!";
                    }
                    else
                    {
                        $retorno["msg"] = "Erro ao cancelar a reserva.";
                    }
                }
            }
        }
    }
}

echo json_encode($retorno);

?>