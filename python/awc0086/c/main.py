import bisect
import os
import sys
from bisect import bisect_right

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, q = map(int, input().split())
    b_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]
    imos: dict[int, int] = {}
    for i in range(q):
        l, r = map(int, input().split())
        if l in imos:
            imos[l] += 1
        else:
            imos[l] = 1
        if r + 1 in imos:
            imos[r + 1] -= 1
        else:
            imos[r + 1] = -1

    imos_sorted = sorted(imos.items(), key=lambda x: x[0])
    # print(imos_sorted)
    # cums = [0] * (n + 2)
    cums: dict[int, int] = {}
    cum_pre = 0
    for key, value in imos_sorted:
        cums[key] = cum_pre + value
        cum_pre = cums[key]
    cum_tuples = list(cums.items())
    # print(cum_tuples)
    ans = 0
    for b in b_s:
        target = bisect_right(imos_sorted, b, key = lambda x: x[0]) - 1
        # print(b, target)
        if cum_tuples[target][1] % 2 != 0:
            ans += 1
    print(ans)



if __name__ == '__main__':
    main()
