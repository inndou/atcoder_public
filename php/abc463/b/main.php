<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $x] = fscanf(STDIN, "%d %s");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}
switch ($x) {
    case 'A':
        $key = 0;
        break;
    case 'B':
        $key = 1;
        break;
    case 'C':
        $key = 2;
        break;
    case 'D':
        $key = 3;
        break;
    case 'E':
        $key = 4;
        break;
    default:
        throw new Exception('Invalid input');
}
//echo $key . PHP_EOL;
for($i = 0; $i < $n; $i++) {
    [$s] = fscanf(STDIN, "%s");
    if($s[$key] === 'o') {
        echo 'Yes' . PHP_EOL;
        return;
    }
}
echo 'No' . PHP_EOL;
