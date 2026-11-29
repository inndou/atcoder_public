<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
$ks = array_map('intval', explode(' ', trim(fgets(STDIN))));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$cards = range(0,  $n - 1);
$faces = array_fill(0, $n, 1);
for($i = 0; $i < $q; $i++) {
    $reverseds = array_reverse(array_slice($cards, 0, $ks[$i]));
    $reversed_faces = array_reverse(array_map(fn($card) => - $card, array_slice($faces, 0, $ks[$i])));
    $rests = array_slice($cards, $ks[$i]);
    $rest_faces = array_slice($faces, $ks[$i]);
    $cards = array_merge($reverseds, $rests);
    $faces = array_merge($reversed_faces, $rest_faces);

//for($j = 0; $j < $n; $j++) { echo ($cards[$j] + 1) * $faces[$j] . PHP_EOL;
//}
//echo PHP_EOL;
}

for($i = 0; $i < $n; $i++) {
    echo ($cards[$i] + 1) * $faces[$i] . PHP_EOL;
}


