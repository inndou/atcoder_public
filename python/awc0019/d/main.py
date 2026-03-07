import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, t = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    abcs = []
    ans = 0
    for i in range(n):
        a, b, c = map(int, input().split())
        if b >= t:
            ans += a
        else:
            abcs.append([a, c])

    dps = [[-sys.maxsize] * (m + 1) for _ in range(len(abcs) + 1)]
    dps[0][0] = 0
    for i in range(1, len(abcs) + 1):
        a, c = abcs[i - 1]
        for j in range(m + 1):
            if dps[i - 1][j] == -sys.maxsize:
                continue

            # 追加あり
            if j + c <= m:
                dps[i][j + c] = max(dps[i][j + c], dps[i - 1][j] + a)

            # 追加なし
            dps[i][j] = max(dps[i][j], dps[i - 1][j])

    print(ans + max(dps[len(abcs)]))

if __name__ == '__main__':
    main()
