<?php

//[$n] = fscanf(STDIN, "%d");
[$x, $y] = fscanf(STDIN, "%s %s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$os = [
    "Ocelot" => 0 ,
    "Serval" => 1 ,
    "Lynx" => 2
];

if($os[$x] >= $os[$y]) {
    echo 'Yes' . PHP_EOL;
} else {
    echo 'No' . PHP_EOL;
}

