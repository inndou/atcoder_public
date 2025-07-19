<?php

[$s] = fscanf(STDIN, "%s");

$stocks = [];
for($i = 0; $i < strlen($s); $i++) {
    if ($s[$i] === '#') {
        $stocks[] = $i + 1;
        if (count($stocks) === 2) {
            echo $stocks[0] . ',' . $stocks[1] . PHP_EOL;
            $stocks = [];
        }
    }
}


