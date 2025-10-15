<?php

//[$n] = fscanf(STDIN, "%d");
[$t] = fscanf(STDIN, "%d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}

for($i = 0; $i < $t; $i++) {
    [$n, $m, $k] = fscanf(STDIN, "%d %d %d");
    [$s] = fscanf(STDIN, "%s");

    $graphs = array_fill(0, $n, []);
    for($j = 0; $j < $m; $j++) {
        [$u, $v] = fscanf(STDIN, "%d %d");
        $u--; $v--;
        $graphs[$u][] = $v;
//        $graphs[$v][] = $u;
    }

    $dps = array_fill(0, $k * 2 + 1, array_fill(0, $n, false));
    for($j = 0; $j < $n; $j++) {
        if($s[$j] === 'A') {
            $dps[0][$j] = true;
        }
    }

    dfs(1);
//    var_dump($dps[$k * 2][0]);
    echo $dps[2 * $k][0] ? 'Alice' : 'Bob';
    echo PHP_EOL;
}


/**
 * @param int $try_cnt
 * @param bool $is_same true: Alice, false: Bob
 * @return void
 * @throws Exception
 */
function dfs(int $try_cnt, bool $is_same = false) {
    global $dps, $n, $graphs, $k;

    if($try_cnt === $k * 2 + 1) {
        return;
    }

    for($node = 0; $node < $n; $node++) {
        foreach ($graphs[$node] as $neighbor_node) {
            if($is_same === true) { // alice
                if ($dps[$try_cnt - 1][$neighbor_node] === true) {
                    $dps[$try_cnt][$node] = true;
                    break;
                }
                $dps[$try_cnt][$node] = false;
            } else { // bob
                if ($dps[$try_cnt - 1][$neighbor_node] === false) {
                    $dps[$try_cnt][$node] = false;
                    break;
                }
                $dps[$try_cnt][$node] = true;
            }
        }
    }

    dfs($try_cnt + 1, !$is_same);
}





//for($i = 0; $i < $t; $i++) {
//    [$n, $m, $k] = fscanf(STDIN, "%d %d %d");
//    [$s] = fscanf(STDIN, "%s");
//
//    $graphs = array_fill(0, $n, []);
//    for($j = 0; $j < $m; $j++) {
//        [$u, $v] = fscanf(STDIN, "%d %d");
//        $u--; $v--;
//        $graphs[$u][] = $v;
//    }
//
//    $result = dfs(0, $k * 2);
////    var_dump($result);
//    if($result === true) {
//        echo 'Alice' . PHP_EOL;
//    } else {
//        echo 'Bob' . PHP_EOL;
//    }
//}
//
//
//function dfs($node, $depth) {
//    global $s, $graphs;
//
//    if($depth === 0) {
//        if ($s[$node] === 'A') {
//            $is_win = true;
//        } else {
//            $is_win = false;
//        }
//        return $is_win;
//    }
//
//    foreach($graphs[$node] as $neighbor_node) {
//        if(dfs($neighbor_node, $depth - 1) === false) {
//            return true;
//        };
//    }
//    return false;
//}


// TODO 通常のdfsの場合、tle ゲームdb
// TODO alice先手で交互に行うので、偶数回目はalice、奇数回目はbob
// TODO 不偏ゲームではない。aliceはAへ、bobはBへ
// TODO 通常のdfsの場合、なぜtil以外は正解だった？

