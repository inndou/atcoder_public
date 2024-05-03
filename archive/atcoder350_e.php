<?php


fscanf(STDIN, "%d %d", $n, $m);

// 無向グラフの作成
$graph = [];
for($i = 0; $i < $m; $i++) {
	fscanf(STDIN, "%d %d", $a, $b);
	$graph[$a][] = $b;
	$graph[$b][] = $a;
}
// 無向グラフの値がない場合の埋め
for($i = 1; $i <= $n; $i++) {
	if(isset($graph[$i]) === false) {
		$graph[$i] = [];
	}
}

$ans = 0;
for($i = 1; $i <= $n; $i++) {
	$self = $i;
	$self_friends = $graph[$self];
	$self_friend_number = count($self_friends);
	for($j = 0; $j < $self_friend_number; $j++) {
		$friend = $self_friends[$j];
		$friend_friends = $graph[$friend];
		$friend_friend_number = count($friend_friends);
		for($k = 0; $k < $friend_friend_number; $k++) {
			$friend_friend = $friend_friends[$k];
			if(in_array($friend_friend, $self_friends) === false && $friend_friend !== $self) { // 自分の友達でない場合
				// 友達になる
				$graph[$self][] = $friend_friend;
				$graph[$friend_friend][] = $self;

				// ループ内の変数も変更
				$self_friends[] = $friend_friend;
				$friend_friends[] = $self;
				$ans++;
			}
		}
	}
}

echo $ans . PHP_EOL;