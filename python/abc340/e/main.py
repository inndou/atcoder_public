import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


class BinaryIndexedTree() :
    def __init__(self, n: int):
        self.__tree_size = n
        while self.__tree_size <= n:
            self.__tree_size *= 2

        self.__trees = [0] * (self.__tree_size + 1)

    def update(self, leaf_right_pos: int, value: int)-> None:
        index = leaf_right_pos + 1
        while index <= self.__tree_size:
            self.__trees[index] += value
            index += index & -index

    def query(self, leaf_right_pos: int)-> int:
        result = 0
        index = leaf_right_pos + 1
        while index > 0:
            result += self.__trees[index]
            index -= index & -index
        return result


    def get_trees(self):
        return self.__trees

def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    b_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    # 区間更新・一点取得 TODO memo
    bt = BinaryIndexedTree(n)
    # 初期累積和
    for i in range(len(a_s)):
        if i == 0:
            bt.update(i, a_s[i])
        else:
            bt.update(i, a_s[i] - a_s[i - 1])

    for b in b_s:
        # 取得
        ball_num = bt.query(b)

        # 一点更新
        bt.update(b, -ball_num)
        bt.update(b + 1, +ball_num)

        # 循環分累積和
        ball_round = ball_num // n
        if ball_round != 0:
            bt.update(0, ball_round)

        # 余り分累積和
        ball_rest = ball_num % n
        if ball_rest != 0:
            left = b + 1
            right = b + ball_rest
            if right < n:
                bt.update(left, 1)
                bt.update(right + 1, -1)
            else:
                bt.update(left, 1)
                bt.update(0, 1)
                bt.update(right - n + 1, -1)

    anss = [];
    for i in range(n):
        anss.append(bt.query(i))

    print(*anss)

if __name__ == '__main__':
    main()
