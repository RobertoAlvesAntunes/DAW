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
    $IDcliente = $conn->real_escape_string($_GET["IDcliente"]);
    $entrada = $conn->real_escape_string($_GET["entrada"]);
    $dias = $conn->real_escape_string($_GET["dias"]);

    if ($IDcliente == "" || $entrada == "" || $dias == "" || $dias <= 0)
    {
        $retorno["msg"] = "Informe o cliente, a data de entrada e uma quantidade de dias maior que zero.";
    }
    else
    {
        // a diária começa e termina ao meio-dia: a saída é a entrada mais os dias
        $saida = date("Y-m-d", strtotime($entrada . " +" . $dias . " days"));

        $comandoSQL = "SELECT * FROM `cliente` WHERE `IDcliente` = '$IDcliente'";
        $resultado = $conn->query($comandoSQL);

        if ($resultado->num_rows == 0)
        {
            $retorno["msg"] = "Cliente não encontrado.";
        }
        else if ($acao == "reservarVaga")
        {
            $IDcama = $conn->real_escape_string($_GET["IDcama"]);

            $comandoSQL = "SELECT * FROM `cama` WHERE `IDcama` = '$IDcama'";
            $resultado = $conn->query($comandoSQL);

            if ($resultado->num_rows == 0)
            {
                $retorno["msg"] = "Vaga não encontrada.";
            }
            else
            {
                $cama = $resultado->fetch_assoc();
                $IDquarto = $cama["IDquarto"];

                $comandoSQL = "SELECT * FROM `quarto` WHERE `IDquarto` = '$IDquarto'";
                $resultado = $conn->query($comandoSQL);
                $quarto = $resultado->fetch_assoc();

                $valor = $quarto["diaria"] * $dias;

                $comandoSQL = "SELECT * FROM `reserva` WHERE `IDcama` = '$IDcama' AND `status` = 'ativa' AND `entrada` < '$saida' AND `saida` > '$entrada'";
                $resultado = $conn->query($comandoSQL);

                if ($resultado->num_rows > 0)
                {
                    $retorno["msg"] = "Vaga indisponível neste período.";
                }
                else
                {
                    $comandoSQL = "INSERT INTO `reserva`(`IDcliente`, `IDcama`, `entrada`, `dias`, `saida`, `valor`, `status`) VALUES ('$IDcliente','$IDcama','$entrada','$dias','$saida','$valor','ativa')";
                    $resultado = $conn->query($comandoSQL);

                    if ($resultado)
                    {
                        $retorno["msg"] = "Vaga reservada com sucesso! Saída em " . $saida . ". Valor: R$ " . $valor;
                    }
                    else
                    {
                        $retorno["msg"] = "Erro ao reservar a vaga.";
                    }
                }
            }
        }
        else if ($acao == "reservarQuarto")
        {
            $IDquarto = $conn->real_escape_string($_GET["IDquarto"]);

            $comandoSQL = "SELECT * FROM `quarto` WHERE `IDquarto` = '$IDquarto'";
            $resultado = $conn->query($comandoSQL);

            if ($resultado->num_rows == 0)
            {
                $retorno["msg"] = "Quarto não encontrado.";
            }
            else
            {
                $quarto = $resultado->fetch_assoc();
                $valor = $quarto["diaria"] * $dias;

                $comandoSQL = "SELECT * FROM `cama` WHERE `IDquarto` = '$IDquarto'";
                $resultadoCama = $conn->query($comandoSQL);

                if ($resultadoCama->num_rows < $quarto["capacidade"])
                {
                    $retorno["msg"] = "Este quarto ainda não tem todas as vagas cadastradas.";
                }
                else
                {
                    $livre = true;
                    $ids = array();
                    $qtd = 0;

                    while ($cama = $resultadoCama->fetch_assoc())
                    {
                        $IDcama = $cama["IDcama"];

                        $comandoSQL = "SELECT * FROM `reserva` WHERE `IDcama` = '$IDcama' AND `status` = 'ativa' AND `entrada` < '$saida' AND `saida` > '$entrada'";
                        $resultado = $conn->query($comandoSQL);

                        if ($resultado->num_rows > 0)
                        {
                            $livre = false;
                        }

                        $ids[$qtd] = $IDcama;
                        $qtd = $qtd + 1;
                    }

                    if (!$livre)
                    {
                        $retorno["msg"] = "O quarto não está totalmente livre neste período.";
                    }
                    else
                    {
                        $ok = true;

                        for ($i = 0; $i < $qtd; $i++)
                        {
                            $IDcama = $ids[$i];

                            $comandoSQL = "INSERT INTO `reserva`(`IDcliente`, `IDcama`, `entrada`, `dias`, `saida`, `valor`, `status`) VALUES ('$IDcliente','$IDcama','$entrada','$dias','$saida','$valor','ativa')";
                            $resultado = $conn->query($comandoSQL);

                            if (!$resultado)
                            {
                                $ok = false;
                            }
                        }

                        $total = $valor * $qtd;

                        if ($ok)
                        {
                            $retorno["msg"] = "Quarto reservado com sucesso (" . $qtd . " vagas). Saída em " . $saida . ". Total: R$ " . $total;
                        }
                        else
                        {
                            $retorno["msg"] = "Erro ao reservar o quarto.";
                        }
                    }
                }
            }
        }
    }
}

echo json_encode($retorno);

?>