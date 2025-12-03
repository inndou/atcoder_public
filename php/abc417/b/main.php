<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$as = array_map('intval', explode(' ', trim(fgets(STDIN))));
$bs = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$dists = [];
for($i = 0; $i < $n; $i++) {
    $dists[$as[$i]] ??= 0;
    $dists[$as[$i]]++;
}

for($i = 0; $i < $m; $i++) {
    $b = $bs[$i];
    if(isset($dists[$b])){
         if($dists[$b] > 0) {
             $dists[$b]--;
         } else {
             unset($dists[$b]);
         }
    }
}

ksort($dists);
$anss = [];
foreach($dists as $a => $num) {
    for($i = 0; $i < $num; $i++) {
        $anss[] = $a;
    }
}
echo implode(' ', $anss) . PHP_EOL;
