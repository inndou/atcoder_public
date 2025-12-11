<?php

[$n] = fscanf(STDIN, "%d");
//[$w, $b] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

echo $n * ($n + 1) / 2 . PHP_EOL;

//for($i = 0; $i < 1000000; ++$i) {
//    if($w * 1000 < $b * ($i + 1)) {
//        echo $i + 1 . PHP_EOL;
//        exit;
//    }
//}




