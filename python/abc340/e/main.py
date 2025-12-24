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

    # print(bt.query(0))
    # print(bt.query(1))
    # print(bt.query(2))
    # print(bt.query(3))
    # print(bt.query(4))
    # print(bt.get_trees())

    c = 0
    for b in b_s:
        # 取得
        ball_num = bt.query(b)

        # 1点更新 ok
        bt.update(b, -ball_num)
        bt.update(b + 1, +ball_num)

        # 区間更新
        # 周回
        if (b + ball_num) % n > 0:
            bt.update(0, 1)

        # 残り
        if (b + ball_num) % n < n:
            bt.update(b + 1, 1)
            bt.update((b + ball_num) % n + 1, -1)
        else:
            if b + 1 == n: # またがった前半
                bt.update(0, 1)
                bt.update(1 % n, -1)
            else:
                bt.update(b + 1, 1)

            # またがった後半
            bt.update(0, 1)
            bt.update((b + ball_num) % n + 1 - n, -1)

    anss = [];
    for i in range(n):
        anss.append(bt.query(i))

    print(*anss)



    # bt = BinaryIndexedTree(8)
    # bt.update(0, 1)
    # bt.update(1, 1)
    # bt.update(2, 1)
    # bt.update(3, 1)
    # bt.update(4, 1)
    # print(bt.get_trees())
    # print(bt.query(0))
    # print(bt.query(1))
    # print(bt.query(5))



    # dists = [0] * (n)
    # for i in range(n):
    #     a = a_s[i]
    #     dists[a - 1] = a
    #
    # print(*dists)
    #
    # imos = [0] * (2 * n) # 2周
    # for i in range(m):
    #     b = b_s[i]
    #
    #     # 取得
    #     ball_pos = b
    #     ball_num = dists[ball_pos]
    #
    #     # imosの作成
    #     # 通常の円
    #     imos[ball_pos] -= ball_num # ボールの抜き出し
    #     imos[ball_pos + 1] += ball_num
    #
    #     imos[ball_pos + 1] += 1
    #     imos[ball_pos + (ball_num % n) + 1] -= 1
    #
    #     # ループの部分
    #     if ball_num % n == 0:
    #         imos[0] += ball_num // n + 1
    #         imos[n] -= ball_num // n + 1
    #     else:
    #         imos[0] += ball_num // n
    #         imos[n] -= ball_num // n
    #
    #     print(imos)
    #
    #     # TODO 累積和にした場合、2準目以降の抜き出しの際に数がずれているが、基本敵には上記又は下のimos_tmpでok
    #
    #
    # # imos_tmp = [0] * (n)
    # # for i in range(2 * n):
    # #     imos_tmp[i % n] += imos[i]
    # #
    # # print(imos_tmp)
    #
    # # 累積和
    # # dist_tmps = [0] * n
    # # for i in range(n):
    # #     if i == 0:
    # #         dist_tmps[i] += imos_tmp[i]
    # #     else:
    # #         dist_tmps[i] += dist_tmps[(i - 1)] + imos_tmp[i]
    #
    #
    # dist_tmps = [0] * n
    # for i in range(2 * n):
    #     if i == 0:
    #         dist_tmps[i] += imos[i]
    #     else:
    #         dist_tmps[i % n] += dist_tmps[(i - 1) % n] + imos[i]
    #
    # print(dist_tmps)
    # print(dists)


    # TODO フェニック木



if __name__ == '__main__':
    main()
