<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $l] = fscanf(STDIN, "%d %d");
//$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
$values = [];
for($i = 0; $i < $q; $i++) {
    $stdin = trim(fgets(STDIN));
    $values[] = intval(trim($stdin));
}

// 初回はroot_nodeとなる
$root = new Node();
foreach($values as $key => $value) {
    // 最初のクエリでは $root の値を設定する
    if ($key === 0) {
        $root->value = $value;
        continue;
    }

    // 新しいノードを作成し、二分探索木に挿入する
    $node = new Node($value);
    insert($root, $node);
}

// 根から行きがけ順でノードの値を記録
rec($root);

// 配列 $number の中身を空白区切りで出力
echo implode(" ", $number) . PHP_EOL;




class Node{
    public ?Node $parent = null;
    public ?Node $left = null;
    public ?Node $right = null;
    public int $value;

    public function __construct(int $value = 0) {
        $this->value = $value; // ノードに付随している値
    }
}

function insert(Node $root, Node $node): void {
    // 最初はroot_nodeをチェック
    $parent_node = null;
    $child_node = $root;
    $value = $node->value;

    // $child_nodeがnullの場合、その位置に挿入する
    while ($child_node !== null) {
        $parent_node = $child_node;

        if ($value <= $parent_node->value) {
            $child_node = $parent_node->left;
        } else {
            $child_node = $parent_node->right;
        }
    }

    $node->parent = $parent_node;
    // 挿入
    if ($value <= $parent_node->value) {
        $parent_node->left = $node;
    } else {
        $parent_node->right = $node;
    }
}

// 順序を記録する配列
$number = array();

// ノード $node を始点に、行きがけ順で $number に記録する関数
function rec($node)
{
    global $number;

    if ($node === null) {
        return;
    }

    // 行きがけ順：まず現在のノードの値を記録
    $number[] = $node->value;

    // 左の子ノードが存在すれば再帰的に処理
    if ($node->left !== null) {
        rec($node->left);
    }

    // 右の子ノードが存在すれば再帰的に処理
    if ($node->right !== null) {
        rec($node->right);
    }
}

