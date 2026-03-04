<?php

function desenhaLinha(array $linha) {
    echo "<tr style='background-color: " . $linha["Cor"] . "'>";
    echo "<td>" . $linha["Numero"] . "</td>";
    
    echo "<td>" . $linha["Nome"] . "</td>";
    echo "<td>" . $linha["Posicao"] . "</td>";
    echo "</tr>";
}

$linha1 = array("Numero" => 1, "Nome" => "Tafarel", "Cor" => "yellow", "Posicao" => "ATA");
$linha2 = array("Numero" => 2, "Nome" => "Jorginho", "Cor" => "green", "Posicao" => "MCA");
$linha3 = array("Numero" => 13, "Nome" => "Aldair",  "Cor" => "yellow", "Posicao" => "LD");
$linha4 = array("Numero" => 15, "Nome" => "Marcio Santos",  "Cor" => "green", "Posicao" => "ZAG");
$linha5 = array("Numero" => 6, "Nome" => "Branco",  "Cor" => "yellow", "Posicao" => "LE");
$linha6 = array("Numero" => 5, "Nome" => "Mauro Silva",  "Cor" => "green", "Posicao" => "MCO");
$linha7 = array("Numero" => 8, "Nome" => "Dunga",  "Cor" => "yellow", "Posicao" => "ZAG");
$linha8 = array("Numero" => 17, "Nome" => "Mazinho",  "Cor" => "green","Posicao" => "ATA");
$linha9 = array("Numero" => 9, "Nome" => "Zinho",  "Cor" => "yellow", "Posicao" => "MCA");
$linha10 = array("Numero" => 11, "Nome" => "Romario",  "Cor" => "green", "Posicao" => "ZAG");
$linha11 = array("Numero" => 7, "Nome" => "Bebeto",  "Cor" => "yellow", "Posicao" => "ATA");

$linhas = array($linha1, $linha2, $linha3, $linha4, $linha5, $linha6, $linha7, $linha8, $linha9, $linha10, $linha11);

echo "<table border=1>";

echo "<tr>";
echo "<td>Numero</td>";
echo "<td>Nome</td>";
echo "<td>Posição</td>";
echo "</tr>";

foreach($linhas as $l)      
    desenhaLinha($l);

echo "</table>";