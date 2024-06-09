
<?php
[$n] = fscanf(STDIN, '%d');

$graph_reverses = [];
for($i = 1; $i <= $n; $i++) {
	[$p] = fscanf(STDIN, '%d');

	$graph_reverses[$i][] = $p; // 上司が要素
}

[$q] = fscanf(STDIN, '%d');
$graph_flattens = [];
$low_starts = array_keys($graph_reverses);
foreach ($low_starts as $low_start) {
	findHigh($low_start, $low_start);
}

while ($query = trim(fgets(STDIN))) {
	[$a, $b] = explode(' ', $query);

	// 再帰的に探索
	if(isset($graph_flattens[$a][$b]) === true) {
		echo 'Yes' . PHP_EOL;
	} else {
		echo 'No' . PHP_EOL;
	}
}

function findHigh($low_start, $low) {
	global $graph_reverses, $graph_flattens;
	// 再帰完了条件
	if($low == 1) {
		return;
	}

	if(isset($graph_reverses[$low])) {
		foreach ($graph_reverses[$low] as $high) {
			findHigh($low_start, $high);
			$graph_flattens[$low_start][$high] = true;
		}
	}
}



// 公式テキストの変形 TODO 難しい
//// 入力を取得
//[$n] = fscanf(STDIN, '%d');
//
//// 根（社長）の頂点番号
//$root_index = -1;
//// edges[i]: 頂点 i の子（部下）の頂点番号たち
//$graphs = array_fill(0, $n, []);
//
//for($i = 1; $i <= $n; $i++) {
//	[$p] = fscanf(STDIN, '%d');
//
//	if ($p == -1) {
//		$root_index = $i;
//	} else {
//		$graphs[$p - 1][] = $i; // 部下が要素 // TODO -1している
//	}
//}
//
//[$q] = fscanf(STDIN, '%d');
//$count = 0;
//while ($query = trim(fgets(STDIN))) {
//	[$a, $b] = explode(' ', $query);
//
//	$queries[$a - 1][] = [$count, $b - 1]; // TODO -1している 部下が要素
//}
//
//// 答えとなる値。True/False で格納する
//$ans = array_fill(0, $q, false);
//// boss[i]: 頂点 i が今見ている頂点の上司なら True
//$bosses = array_fill(0, $n, false);
//
//// 再帰関数で深さ優先探索を実装する
//function dfs($i) {
//    global $queries, $graphs, $ans, $bosses;
//
//    // クエリを処理する
//    if (isset($queries[$i])) {
//        foreach ($queries[$i] as $query) {
//            list($count, $boss) = $query;
//            $ans[$count] = $bosses[$boss]; // クエリにボスが居るかどうかの判断(部下をボスに順次して)
//        }
//    }
//
//    // 自身を上司に設定する
//    $bosses[$i] = true;
//
//    // 再帰的に子を見ていく
//    foreach ($graphs[$i] as $j) {
//        dfs($j);
//    }
//
//    // 抜けるときに自身を上司から外す
//    $bosses[$i] = false;
//}
//
//// 根に対して呼び出す
//dfs($root_index);
//
//// 答えを全部まとめて出力する
//for ($i = 0; $i < $q; $i++) {
//    echo $ans[$i] ? "Yes\n" : "No\n";
//}
