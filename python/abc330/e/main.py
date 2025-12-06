import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


class BinaryIndexedTree:
    def __init__(self, n: int):
        self._treeSize = 1
        while self._treeSize < n:
            self._treeSize *= 2

        self._tree = [0] * (self._treeSize + 1)

    def update(self, leafPos: int, leafValue: int)-> None:
        # for( let i = 0; i <= this.#_leefPos; i += i & -i)
        i = leafPos + 1
        while i < self._treeSize:
            self._tree[i] += leafValue
            i += i & -i

    def query(self, leafRightPos: int) -> int:
        # for( let i = this.#_leefPos; i >= 1; i -= i & -i)
        i = leafRightPos + 1
        sum = 0
        while i >= 1:
            sum += self._tree[i]
            i -= i & -i
        return sum


def bisect_left(bit, n: int) -> int:
    ok = -1
    ng = n
    while abs(ng - ok) > 1:
        mid = (ok + ng) // 2
        if bit.query(mid) > mid:
            ok = mid
        else:
            ng = mid

    return ok + 1


def main() -> None:
    # n = int(input())
    n, q = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    num_max = 2 * (10 ** 5)

    bit = BinaryIndexedTree(num_max)
    a_dists = {}
    for i in range(n):
        a = a_s[i]

        # 度数分布
        if a in a_dists:
            a_dists[a] += 1
        else:
            a_dists[a] = 1

        # bit
        if a <= num_max:
            if(bit.query(a) - bit.query(a - 1) != 1):
                bit.update(a, 1)

    # TODO debug
    # for i in range(n):
    #     print(bit.query(i))

    # TODO debug
    # for i in range(n):
    #     print(bit.query(i), sep=" ", end="")
    #
    # print()

    for j in range(q):
        a_remove_idx, a_add = map(int, input().split())
        a_remove_idx -= 1
        a_remove = a_s[a_remove_idx]
        a_s[a_remove_idx] = a_add

        # 度数の調整

        # bitの調整
        a_dists[a_remove] -= 1
        if a_remove <= num_max:
            if a_dists[a_remove] == 0:
                bit.update(a_remove, -1)

        if a_add in a_dists:
            a_dists[a_add] += 1
        else:
            a_dists[a_add] = 1
        if a_add <= num_max:
            if a_dists[a_add] == 1:
                bit.update(a_add, 1)

        # TODO debug
        print(bisect_left(bit, num_max))
        # for i in range(n):
        #     print(bit.query(i), sep=" ", end="")
        #
        # print()

if __name__ == '__main__':
    main()

















