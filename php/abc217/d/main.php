<?php

//[$n] = fscanf(STDIN, "%d");
//[$n, $m] = fscanf(STDIN, "%d %d");
//$as = explode(' ', trim(fgets(STDIN)));
//$as = [];
//while ($stdin = trim(fgets(STDIN))) {
//	$as[] = explode(' ', $stdin);
//}


/**
 * AVL木
 */
class AVLNode
{
    private int $_value;
    private int $_height;
    private ?AVLNode $_left;
    private ?AVLNode $_right;

    public function getValue(): int
    {
        return $this->_value;
    }

    public function setValue(int $value): void
    {
        $this->_value = $value;
    }

    public function getHeight(): int
    {
        return $this->_height;
    }

    public function setHeight(int $height): void
    {
        $this->_height = $height;
    }

    public function getLeft(): ?AVLNode
    {
        return $this->_left;
    }

    public function setLeft(?AVLNode $left): void
    {
        $this->_left = $left;
    }

    public function getRight(): ?AVLNode
    {
        return $this->_right;
    }

    public function setRight(?AVLNode $right): void
    {
        $this->_right = $right;
    }




    public function __construct(int $value)
    {
        $this->_value = $value;
        $this->_height = 1;
        $this->_left = null;
        $this->_right = null;
    }
}

// 平衡二分木（AVL木）を用いた順序付き集合クラス
class OrderedSet
{
    private ?AVLNode $root = null;

    // ノードの高さを取得
    private function height(?AVLNode $node): int {
        return $node ? $node->getHeight() : 0;
    }

    // ノードのバランス係数を取得
    private function getBalance(?AVLNode $node): int {
        return $node ? $this->height($node->getLeft()) - $this->height($node->getRight()) : 0;
    }

    // 右回転（Right Rotate）
    private function rightRotate(AVLNode $y): AVLNode {
        $x = $y->getLeft();
        $T2 = $x->getRight();

        // 回転処理
        $x->setRight($y);
        $y->setLeft($T2);

        // 高さの更新
        $y->setHeight(max($this->height($y->getLeft()), $this->height($y->getRight())) + 1);
        $x->setHeight( max($this->height($x->getLeft()), $this->height($x->getRight())) + 1);

        return $x;
    }

    // 左回転（Left Rotate）
    private function leftRotate(AVLNode $x): AVLNode {
        $y = $x->getRight();
        $T2 = $y->getLeft();

        // 回転処理
        $y->setLeft($x);
        $x->setRight($T2);

        // 高さの更新
        $x->setHeight(max($this->height($x->getLeft()), $this->height($x->getRight())) + 1);
        $y->setHeight(max($this->height($y->getLeft()), $this->height($y->getRight())) + 1);

        return $y;
    }

    // 再帰的に挿入処理を行う
    private function insert(?AVLNode $node, int $value): AVLNode {
        // 1. 通常の二分探索木（BST）の挿入処理
        if ($node === null) {
            return new AVLNode($value);
        }

        if ($value < $node->getValue()) {
            $node->setLeft($this->insert($node->getLeft(), $value));
        } else if ($value > $node->getValue()) {
            $node->setRight($this->insert($node->getRight(), $value));
        } else {
            // 重複する値は追加しない
            return $node;
        }

        // 2. ノードの高さを更新
        $node->setHeight(1 + max($this->height($node->getLeft()), $this->height($node->getRight())));

        // 3. バランス係数を取得
        $balance = $this->getBalance($node);

        // 4. バランスが崩れている場合の回転処理

        // Left Left Case
        if ($balance > 1 && $value < $node->getLeft()->getValue()) {
            return $this->rightRotate($node);
        }

        // Right Right Case
        if ($balance < -1 && $value > $node->getRight()->getValue()) {
            return $this->leftRotate($node);
        }

        // Left Right Case
        if ($balance > 1 && $value > $node->getLeft()->getValue()) {
            $node->setLeft($this->leftRotate($node->getLeft()));
            return $this->rightRotate($node);
        }

        // Right Left Case
        if ($balance < -1 && $value < $node->getRight()->getValue()) {
            $node->setRight($this->rightRotate($node->getRight()));
            return $this->leftRotate($node);
        }

        return $node;
    }

    // 外部からの追加用メソッド
    public function add(int $value): void
    {
        $this->root = $this->insert($this->root, $value);
    }

    // ノードのうち、最小値を持つノードを返す
    private function minValueNode(AVLNode $node): AVLNode {
        $current = $node;
        while ($current->getLeft() !== null) {
            $current = $current->getLeft();
        }
        return $current;
    }

    // 再帰的に削除処理を行う
    private function deleteNode(AVLNode $node, int $value): ?AVLNode
    {
        if ($node === null) {
            return $node;
        }

        if ($value < $node->getValue()) {
            $node->setLeft($this->deleteNode($node->getLeft(), $value));
        } else if ($value > $node->getValue()) {
            $node->setRight($this->deleteNode($node->getRight(), $value));
        } else {
            // 削除対象ノードを発見
            if ($node->getLeft() === null || $node->getRight() === null) {
                $temp = $node->getLeft() ? $node->getLeft() : $node->getRight();
                if ($temp === null) {
                    // 子を持たない場合
                    $node = null;
                } else {
                    // 片方の子を持つ場合
                    $node = $temp;
                }
            } else {
                // 2つの子を持つ場合、右部分木の最小ノード（中継点）を取得
                $temp = $this->minValueNode($node->getRight());
                $node->setValue($temp->getValue());
                $node->setRight($this->deleteNode($node->getRight(), $temp->getValue()));
            }
        }

        // ノードがなくなった場合
        if ($node === null) {
            return $node;
        }

        // 高さの更新
        $node->setHeight(1 + max($this->height($node->getLeft()), $this->height($node->getRight())));

        // バランス係数を取得
        $balance = $this->getBalance($node);

        // バランスが崩れている場合の回転処理

        // Left Left Case
        if ($balance > 1 && $this->getBalance($node->getLeft()) >= 0) {
            return $this->rightRotate($node);
        }

        // Left Right Case
        if ($balance > 1 && $this->getBalance($node->getLeft()) < 0) {
            $node->getLeft($this->leftRotate($node->getLeft()));
            return $this->rightRotate($node);
        }

        // Right Right Case
        if ($balance < -1 && $this->getBalance($node->getRight()) <= 0) {
            return $this->leftRotate($node);
        }

        // Right Left Case
        if ($balance < -1 && $this->getBalance($node->getRight()) > 0) {
            $node->setRight($this->rightRotate($node->getRight()));
            return $this->leftRotate($node);
        }

        return $node;
    }

    // 外部からの削除用メソッド
    public function remove(int $value): void
    {
        $this->root = $this->deleteNode($this->root, $value);
    }

    // 指定した値が存在するかを返す
    public function exists(int $value): bool
    {
        $current = $this->root;
        while ($current !== null) {
            if ($value < $current->getValue()) {
                $current = $current->getLeft();
            } else if ($value > $current->getValue()) {
                $current = $current->getRight();
            } else {
                return true;
            }
        }
        return false;
    }

    // lowerBound: 指定した値以上の最小の値を返す（存在しなければ null）
    public function lowerBound(int $value): ?int
    {
        $result = null;
        $current = $this->root;
        while ($current !== null) {
            if ($current->getValue() >= $value) {
                $result = $current->getValue();
                $current = $current->getLeft();
            } else {
                $current = $current->getRight();
            }
        }
        return $result;
    }

    // デバッグ用：中順巡回により、ソート済みの値の配列を返す
    public function toArray(): array
    {
        $results = [];
        $this->inOrder($this->root, $results);
        return $results;
    }

    private function inOrder(?AVLNode $node, &$result): void
    {
        if ($node === null) return;
        $this->inOrder($node->getLeft(), $result);
        $result[] = $node->getValue();
        $this->inOrder($node->getRight(), $result);
    }
}

// 利用例
$set = new OrderedSet();
$set->add(10);
$set->add(5);
$set->add(20);
$set->add(7);
$set->add(3);
$set->add(15);

echo "OrderedSet の内容 (in-order): " . implode(", ", $set->toArray()) . "\n";

echo "7 は存在しますか？ " . ($set->exists(7) ? "Yes" : "No") . "\n";
echo "8 以上の最小の値 (lowerBound): " . $set->lowerBound(8) . "\n";

$set->remove(10);
echo "10 削除後の内容: " . implode(", ", $set->toArray()) . "\n";

