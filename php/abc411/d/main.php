<?php

//[$n] = fscanf(STDIN, "%d");
[$n, $q] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

$servers = ['pc' => -1, 'pos' => 0];
$pcs = [];
for($i = 0; $i < $n; $i++) {
    $pcs[] = ['pc' => $i, 'pos' => 0, 'chars' => []]; // false: white, true: black
}
for($i = 0; $i < $q; $i++) {
    $queries = explode(' ', trim(fgets(STDIN)));

    $p = $queries[1] - 1;


    if($queries[0] === '1') {
        if($servers['pc'] === $p) {
            // $pcs[$p]['pc'] はそのまま
            $pcs[$p]['pos'] = $servers['pos'];
            $pcs[$p]['chars'] = array_slice($pcs[$p]['chars'], 0, $servers['pos']);
        } else if($servers['pc'] !== -1) {
            $pcs[$p]['pc'] = $servers['pc'];
            $pcs[$p]['pos'] = $servers['pos'];
            $pcs[$p]['chars'] = [];
        } else {
            $pcs[$p]['pc'] = -1;
            $pcs[$p]['pos'] = 0;
            $pcs[$p]['chars'] = [];
        }
    } else if($queries[0] === '2') {
        $s = $queries[2];
        $pcs[$p]['chars'] = array_merge($pcs[$p]['chars'], str_split($s));
    } else if($queries[0] === '3') {
        $servers = ['pc' => $p, 'pos' => $pcs[$p]['pos'] + count($pcs[$p]['chars'])];
    }
}

$ans = [];
$pc_pre = $servers['pc'];
while(true) {
    $chars = $pcs[$pc_pre]['chars'];
    $chars = array_reverse($chars);
    for($i = 0; $i < count($chars); $i++) {
        $ans[] = $chars[$i];
    }


    $pc_cur = $pcs[$pc_pre]['pc'];
    if($pc_pre === $pc_cur) break;
    $pc_pre =  $pc_cur;
}

echo implode('', array_reverse($ans)) . PHP_EOL;





















