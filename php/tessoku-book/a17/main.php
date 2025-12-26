<?php

[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dps = array_fill(0, $n, PHP_INT_MAX);
$dps[0] = 0;
for($i = 0; $i < $n; $i++){
    if($i >= 1) {
        $dps[$i] = min($dps[$i], $dps[$i - 1] + $as[$i - 1]);
    }
    if($i >= 2) {
        $dps[$i] = min($dps[$i], $dps[$i - 2] + $bs[$i - 2]);
    }
}
//print_r($dps);

$routes = [];
$i = $n - 1;
while($i > 0) {
//    echo $dps[$i] . PHP_EOL;
    if($dps[$i] - $as[$i - 1] === $dps[$i - 1]){
        $routes[] = $i + 1;
        $i--;
    } else if($dps[$i] - $bs[$i - 2] === $dps[$i - 2]) {
        $routes[] = $i + 1;
        $i -= 2;
    }
}
$routes[] = 1;
echo count($routes) . PHP_EOL;
echo implode(' ', array_reverse($routes)) . PHP_EOL;

//// dp
//$dps = array_fill(0, $n, PHP_INT_MAX);
//$dps[0] = 0;
//for($i = 1; $i < $n; $i++) {
//    // 2
//    $dps[$i] = min($dps[$i - 1] + $as[$i - 1], $dps[$i]);
//    // 3
//    if($i >= 2) {
//        $dps[$i] = min($dps[$i - 2] + $bs[$i - 2], $dps[$i]);
//    }
//}
//
//
//$route = $n- 1;
//while (true) {
//    $routes[] = $route + 1;
//
//    if($route === 0) break;
//
//    if($dps[$route] - $as[$route - 1] === $dps[$route - 1]) {
//        $route = $route - 1;
//        continue;
//    }
//    if($i >= 2) {
//        if ($dps[$route] - $bs[$route - 2] === $dps[$route - 2]) {
//            $route = $route - 2;
//        }
//    }
//}
//
//echo count ($routes) . PHP_EOL;
//echo implode(" ", array_reverse($routes)) . PHP_EOL;