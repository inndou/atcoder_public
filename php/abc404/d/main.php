<?php

////[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$cs = array_map('intval', explode(' ', trim(fgets(STDIN))));

$zoo_animals = [];
for ($zoo_next = 0; $zoo_next < $m; $zoo_next++) {
    $kas = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $as = array_slice($kas, 1);
    $k = $as[0];

    foreach ($as as $a) {
        $zoo_animals[$a - 1][] = $zoo_next;
    }
}

$ans = PHP_INT_MAX;
$visiteds = array_fill(0, $n, 0);
$animals = array_fill(0, $m, 0);
for ($zoo_next = 0; $zoo_next < $n; $zoo_next++) {
    $visiteds[$zoo_next] = 1;
    dfs($zoo_next, $visiteds, $animals, 0, $cs[$zoo_next]);
}
echo $ans . PHP_EOL;

function dfs(int $zoo, array $visiteds, array $animals, int $visited_count, int $cost):void {
    global $n, $cs, $zoo_animals, $ans;

    foreach ($zoo_animals[$zoo] as $animal) {
        $animals[$animal] += 1;
    }
    $visited_count += 1;

    // 再帰完了条件
    $is_all_animal_visited = true;
    foreach ($animals as $animal => $count) {
        if ($count < 2) {
            $is_all_animal_visited = false;
            break;
        }
    }
    if($is_all_animal_visited === true) {
        $ans = min($ans, $cost);
        return;
    }

    for($zoo_next = 0; $zoo_next < $n; $zoo_next++) {
        // 2回以上の訪問はスキップ
        if($visiteds[$zoo_next] >= 2) {
            continue;
        }
        $visiteds[$zoo_next] += 1;
        dfs($zoo_next, $visiteds, $animals, $visited_count, $cost + $cs[$zoo_next]);
        $visiteds[$zoo_next] -= 1;
    }
}





//$zoos = [];
//for ($i = 0; $i < $m; $i++) {
//	$kas = array_map('intval', explode(' ', trim(fgets(STDIN))));
//    $as = array_slice($kas, 1);
//    foreach ($as as $z) {
//        $zoos[$i][] = $z - 1;
//    }
//}
//
//$ans = PHP_INT_MAX;
//
//$n_bit3 = pow(3, $n);
//for ($s = 0; $s < $n_bit3; $s++) {// 動物園 2回までok
//    $tmp = $s;
//    $cost = 0;
//
//    for ($j = 0; $j < $n; $j++) {
//        $x[$j] = $tmp % 3;
//        $cost += $cs[$j] * $x[$j];
//        $tmp = intdiv($tmp, 3);
//    }
//
//    if ($cost >= $ans) {
//        continue;
//    }
//
//    $ok = true;
//    for ($i = 0; $i < $m; $i++) {
//        $cnt = 0;
//        foreach ($zoos[$i] as $j) {
//            $cnt += $x[$j];
//            if ($cnt >= 2) {
//                break;
//            }
//        }
//        if ($cnt < 2) {
//            $ok = false;
//            break;
//        }
//    }
//    if ($ok === true) {
//        $ans = $cost;
//    }
//}
//
//echo $ans . PHP_EOL;
//
//
