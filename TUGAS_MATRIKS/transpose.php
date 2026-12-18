<?php

$A = [[70, 80, 90, 80], [70, 60, 50, 40], [85, 80, 90, 70]];
$AT = [];

for($b = 0; $b < 3; $b++){
  for($k = 0; $k < 4; $k++){
    $AT[$k][$b] = $A[$b][$k];
  }
}

foreach($AT as $baris){
   echo implode("\t", $baris) . "\n";
}

?>
