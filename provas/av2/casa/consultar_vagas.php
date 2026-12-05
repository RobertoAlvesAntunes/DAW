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
$retorno["msg"] = "";
$retorno["vagas"] = array();

if ($_SERVER["REQUEST_METHOD"] == "GET")
{
    $entrada = $conn->real_escape_string($_GET["entrada"]);
    $dias = $conn->real_escape_string($_GET["dias"]);
    $banheiro = $conn->real_escape_string($_GET["banheiro"]);

    if ($entrada == "" || $dias == "" || $dias <= 0)
    {
        $retorno["msg"] = "Informe a data de entrada e uma quantidade de dias maior que zero.";
    }
    else
    {
        // a diária começa e termina ao meio-dia: a saída de um hóspede não conflita com a entrada de outro no mesmo dia
        $saida = date("Y-m-d", strtotime($entrada . " +" . $dias . " days"));

        $achou = "nao";

        $comandoSQL = "SELECT * FROM `quarto`";

        if ($banheiro != "")
        {
            $comandoSQL = $comandoSQL . " WHERE `banheiro` = '$banheiro'";
        }

        $resultadoQuarto = $conn->query($comandoSQL);

        while ($quarto = $resultadoQuarto->fetch_assoc())
        {
            $IDquarto = $quarto["IDquarto"];

            $comandoSQL = "SELECT * FROM `cama` WHERE `IDquarto` = '$IDquarto'";
            $resultadoCama = $conn->query($comandoSQL);

            $totalCamas = $resultadoCama->num_rows;
            $livres = array();
            $qtdLivres = 0;

            while ($cama = $resultadoCama->fetch_assoc())
            {
                $IDcama = $cama["IDcama"];

                $comandoSQL = "SELECT * FROM `reserva` WHERE `IDcama` = '$IDcama' AND `status` = 'ativa' AND `entrada` < '$saida' AND `saida` > '$entrada'";
                $resultadoReserva = $conn->query($comandoSQL);

                if ($resultadoReserva->num_rows == 0)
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

                        $caracteristicas = $caracteristicas . $caract["nome"];
                    }

                    $cama["quarto"] = $quarto["nome"];
                    $cama["banheiro"] = $quarto["banheiro"];
                    $cama["caracteristicas"] = $caracteristicas;
                    $cama["diaria"] = $quarto["diaria"];
                    $cama["total"] = $quarto["diaria"] * $dias;

                    $livres[$qtdLivres] = $cama;
                    $qtdLivres = $qtdLivres + 1;
                }
            }

            // quarto inteiro livre: todas as vagas do quarto estão cadastradas e livres
            $inteiro = "nao";

            if ($totalCamas == $quarto["capacidade"] && $qtdLivres == $totalCamas)
            {
                $inteiro = "sim";
            }

            for ($i = 0; $i < $qtdLivres; $i++)
            {
                $livres[$i]["quartoInteiro"] = $inteiro;
                $retorno["vagas"][] = $livres[$i];
                $achou = "sim";
            }
        }

        if ($achou == "nao")
        {
            $retorno["msg"] = "Não há vagas disponíveis neste período.";
        }
    }
}

echo json_encode($retorno);

?>