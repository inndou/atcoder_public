<?php

////[$n] = fscanf(STDIN, "%d");
[$n, $m] = fscanf(STDIN, "%d %d");
$cs = array_map('intval', explode(' ', trim(fgets(STDIN))));

$zoo_animals = array_fill(0, $n, []);
for ($animal = 0; $animal < $m; $animal++) {
    $kas = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $as = array_slice($kas, 1);
    $k = $as[0];

    foreach ($as as $a) {
        $zoo_animals[$a - 1][] = $animal;
    }
}

$ans = PHP_INT_MAX;
$animal_nums = array_fill(0, $m, 0);
$cost = 0;
for($zoo_num = 0; $zoo_num < 3; $zoo_num++) {
    dfs(0, $zoo_num, $animal_nums, $cost);
}
echo $ans . PHP_EOL;



function dfs($zoo, $zoo_num, array $animal_nums, int $cost) {
    global $inversion, $zoo_animals, $n, $weapon_conditions, $m;

    // 追加
    foreach($zoo_animals[$zoo] as $animal) {
        $animal_nums[$animal] += $zoo_num;
    }
    $cost += $zoo_num * $weapon_conditions[$zoo];

    // 再帰完了条件
    if($zoo === $n - 1) {
        for($i = 0; $i < $m; $i++) {
            if($animal_nums[$i] < 2) {
                return;
            }
        }
        $inversion = min($cost, $inversion);
        return;
    }



    for($zoo_num = 0; $zoo_num < 3; $zoo_num++) {
        dfs($zoo + 1, $zoo_num, $animal_nums, $cost);
    }
}



// TODO 20250814 x 組合せ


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
