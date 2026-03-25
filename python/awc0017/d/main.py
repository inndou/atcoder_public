import os
import sys
from itertools import combinations

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, k = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    uvbs = {i:{} for i in range(n)}
    for i in range(m):
        u, v, b = map(int, input().split())
        u -= 1; v -= 1
        uvbs[u][v] = b
        # uvbs[v][u] = b
    # print(uvbs)

    comb_alls = combinations(range(n), k)
    ans = -sys.maxsize
    for combs in comb_alls:
        sum = 0
        for i in combs:
            sum += a_s[i]
            if i in uvbs:
                for j in combs:
                    if j in uvbs[i]:
                        sum -= uvbs[i][j]

        # print(sum)
        ans = max(ans, sum)
    print(ans)

if __name__ == '__main__':
    main()
