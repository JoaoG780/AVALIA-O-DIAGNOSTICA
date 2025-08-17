<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Atividade Diagnostica</title>
</head>
<body>

  <?php 

    //------------------------- QUESTÃO 01 --------------------------------

  echo "<h1>Questão 01</h1>";

  $temperaturas = array(21,10,24,13,34);
  $i = 1;
  $soma = 0;

  echo "<ul>";
  foreach ($temperaturas as $temp) {
    echo "<li> Temperatura $i: $temp ºC - ";
    $soma += $temp;
    $i++;

    if ($temp > 30) {
      echo "Alerta: Temperatura Alta! <br>";
    } else if ($temp < 15) {
      echo "Alerta: Temperatura Baixa! <br>";
    } else {
      echo "Temperatura Normal <br>";
    }
  }
  echo "</ul>";

  $media = $soma / 5;

  echo "Média das temperaturas: $media ºC";

  //------------------------- QUESTÃO 02 --------------------------------
  
  echo "<h1>Questão 02</h1>";  
  
  $num = 5;
  
  echo "<ul>";
  for ($i = 1; $i <= 10; $i++) {
    echo "<li>$num x $i = ".($num*$i);
    if (($num*$i) % 2 == 0) {
      echo" - Par";
    } else {
      echo" - Impar";
    }
  }
  echo"</ul>";
  
  //------------------------- QUESTÃO 03 --------------------------------
  
  echo "<h1>Questão 03</h1>";  
  
  $item1 = 31.90;
  $item2 = 24.70;
  $item3 = 44.80;
  $item4 = 49.20;
  $item5 = 59.90;

  $total = $item1 + $item2 + $item3 + $item4 + $item5;
  
  if ($total > 200) {
    echo "Total da Compra: R$ $total <br>";
    echo "<br>";
    echo "Desconto de 10% aplicado: R$ ".$total*0.9;
  } else {
    echo "Total da Compra: R$ $total";
  }
  
  //------------------------- QUESTÃO 04 --------------------------------

  echo "<h1>Questão 04</h1>"; 

  $idades = array(23, 10, 63, 18, 32);
  $criancas = 0;
  $adolescentes = 0;
  $adultos = 0;
  $idosos = 0;

  $j = 1;
  
  echo "<ul>";

  foreach ($idades as $idade) {
    echo "<li>Pessoa $j : $idade anos - ";
    $j++;

    if ($idade < 13) {
        echo "Criança<br>";
        $criancas++;
    } else if ($idade >= 13 && $idade <= 19) {
        echo "Adolescente<br>";
        $adolescentes++;
    } else if ($idade >= 20 && $idade <= 59) {
        echo "Adulto<br>";
        $adultos++;
    } else {
        echo "Idoso<br>";
        $idosos++;
    }
  }

  echo "</ul>";

  echo "Resumo:";

  echo "<ul>";

  echo "<li> Crianças: $criancas";
  echo "<li> Adolescentes: $adolescentes";
  echo "<li> Adultos: $adultos";
  echo "<li> Idosos: $idosos";

  echo "</ul>";
  
  ?>
  
</body>
</html>