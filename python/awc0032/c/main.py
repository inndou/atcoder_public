import os
import sys
from bisect import bisect_left

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, q = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    yps = []
    for i in range(n):
        y, p = map(int, input().split())
        yps.append((y, p))

    yps.sort()

    ys = []
    for i in range(n):
        ys.append(yps[i][0])

    p_cums = [0] * (n + 1)
    for i in range(0, n)[::-1]:
        p_cums[i] = p_cums[i + 1] + yps[i][1]

    # print(ys)
    # print(p_cums)

    for i in range(q):
        l = int(input())

        pos = bisect_left(ys, l)
        # print(pos)
        print(p_cums[pos])

if __name__ == '__main__':
    main()
