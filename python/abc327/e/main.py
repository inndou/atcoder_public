import os
import sys
import math

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    p_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    dps:list[list[float]] = [[-1] * (n + 1) for _ in range(n + 1)]
    dps[0][0] = 0
    for i in range(1, n + 1):
        for j in range(n + 1):
            if dps[i - 1][j] < 0:
                continue

            p = p_s[i - 1]
            # 追加なし
            dps[i][j] = max(dps[i][j], dps[i - 1][j])

            # 追加あり
            if j + 1 <  n + 1:
                dps[i][j + 1] = max(dps[i][j + 1], dps[i - 1][j] * 0.9 + p)

    # print(dps)

    # p_s.sort(key=lambda x: -x)
    # print(*p_s)
    # cums = [0] * (n + 1)
    # cum_divisors = [0] * (n + 1)
    # print(*cums)
    base = 1
    denominator = 0
    ans = -sys.maxsize
    for i in range(1, n + 1):
        nominator = dps[n][i]
        denominator = denominator + base
        base *= 0.9
        minus = 1200 / math.sqrt(i)
        # print(nominator, denominator, minus)

        ans = max(ans, nominator / denominator - minus)

    print(ans)




if __name__ == '__main__':
    main()
