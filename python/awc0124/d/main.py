import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    # dps = [[-1] * 10 ** 4 for i in range(n + 1)]
    dps: list[dict[int, int]] = [{} for i in range(n + 1)]
    dps[0][0] = 0
    for i in range(1, n + 1):
        w, s = map(int, input().split()) # defence w <= k
        for j in dps[i - 1]:
            # 追加あり
            if j + w >= k:
                if k in dps[i]:
                    dps[i][k] = max(dps[i][k], dps[i - 1][j] + s)
                else:
                    dps[i][k] = dps[i - 1][j] + s
            else:
                if j + w in dps[i]:
                    dps[i][j + w] = max(dps[i][j + w], dps[i - 1][j] + s)
                else:
                    dps[i][j + w] = dps[i - 1][j] + s

            # 追加なし
            if j in dps[i]:
                dps[i][j] = max(dps[i][j], dps[i - 1][j])
            else:
                dps[i][j] = dps[i - 1][j]

    if k in dps[n]:
        print(dps[n][k])
    else:
        print(-1)




if __name__ == '__main__':
    main()
