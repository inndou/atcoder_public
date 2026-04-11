import math
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    cums = [0] * (n + 1)
    for i in range(1, n + 1):
        cums[i] = cums[i - 1] + a_s[i - 1]
    # print(cums)
    for i in range(n + 1):
        cums[i] = cums[i] % k
    # print(cums)
    dists: dict[int, int] = {}
    for i in range(n + 1):
        if cums[i] in dists:
            dists[cums[i]] += 1
        else:
            dists[cums[i]] = 1


    # print(dists)
    ans = 0
    for i, dist in dists.items():
        value = dist
        if value - 1 >= 0:
            # print(math.factorial(value - 1))
            # ans += math.factorial(value - 1)
            ans += value * (value - 1)
    print(ans // 2)


if __name__ == '__main__':
    main()
