<?php

[$q] = fscanf(STDIN, "%d");
//[$n, $l] = fscanf(STDIN, "%d %d");
//$ts = array_map('intval', explode(' ', trim(fgets(STDIN))));
$root_node = new Node();
for($i = 0; $i < $q; $i++) {
    $stdin = trim(fgets(STDIN));
    [$query, $value] = explode(' ', trim($stdin));

    if($query == 0) {
        // 最初のクエリでは $root の値を設定する
        if ($i === 0) {
            $root_node->value = $value;
            continue;
        }

        // 新しいノードを作成し、二分探索木に挿入する
        $node = new Node($value);
        insert($root_node, $node);
    } else if($query == 1) {
        $is_find = search($root_node, $value);
        if($is_find === true) {
            echo 'Yes' . PHP_EOL;
        } else {
            echo 'No' . PHP_EOL;
        }
    } else {
        $is_deleted = delete($root_node, $value);
        if($is_deleted === true) {
            echo 'Completed' . PHP_EOL;
        } else {
            echo 'Error' . PHP_EOL;
        }
    }
}


// 最小値ノードを返す関数
function min_node($node)
{
    while ($node->left !== null) {
        $node = $node->left;
    }
    return $node;
}

// 二分探索木からキー $v のノードを削除する関数
function delete(Node $root_node, int $value)
{
    $parent_node = $root_node;

    // 次に見るノード $now が null でない限りループ
    while ($parent_node !== null) {
        // もし $now のキーが $v ならば、ループを抜ける
        if ($parent_node->value == $value) {
            break;
        }
        // $v が $now->value 以下なら左、そうでなければ右へ進む
        if ($value <= $parent_node->value) {
            $parent_node = $parent_node->left;
        } else {
            $parent_node = $parent_node->right;
        }
    }

    // ループ終了時点で $now が null なら、キー $v のノードは存在しない
    if ($parent_node === null) {
        return false;
    }

    if ($parent_node->left !== null && $parent_node->right !== null) {
        // $now が左右両方の子を持つ場合
        // $now の右部分木の最小値ノードから次に大きいキーを取得
        $nex_key = min_node($parent_node->right)->value;
        // 再帰的に nex_key のノードを削除し、
        // $now の値を nex_key に更新する
        delete_key($nex_key);
        $parent_node->value = $nex_key;
    } else {
        // 子が 1 個以下の場合
        $par = $parent_node->parent;
        $ch = null;
        if ($parent_node->left !== null) {
            $ch = $parent_node->left;
        }
        if ($parent_node->right !== null) {
            $ch = $parent_node->right;
        }

        // 子ノードが存在する場合は、その親を $par に設定
        if ($ch !== null) {
            $ch->parent = $par;
        }

        // $now が親の左の子の場合
        if ($par !== null) {
            if ($par->left === $parent_node) {
                $par->left = $ch;
            } elseif ($par->right === $parent_node) {
                $par->right = $ch;
            }
        } else {
            // $now がルートの場合、グローバル $root を更新
            $root_node = $ch;
        }

        // $now を削除（PHP のガベージコレクションに任せるため unset してもよい）
        unset($parent_node);
    }

    // 削除成功
    return true;
}



function search(Node $root_node, int $value) {
    $parent_node = $root_node;

    while ($parent_node !== null) {
        if($parent_node->value === $value) {
            return true;
        } else if($parent_node->value > $value) {
            $child_node = $parent_node->left;
        } else {
            $child_node = $parent_node->right;
        }
        $parent_node = $child_node;
    }

    return false;
}


class Node{
    public ?Node $parent = null;
    public ?Node $left = null;
    public ?Node $right = null;
    public int $value;

    public function __construct(int $value = 0) {
        $this->value = $value; // ノードに付随している値
    }
}

function insert(Node $root_node, Node $node): void {
    // 最初はroot_nodeをチェック
    $parent_node = null;
    $child_node = $root_node;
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

