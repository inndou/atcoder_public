import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, w = map(int, input().split())

    dps = [[sys.maxsize] * w for _ in range(n)]
    dps[0][0] = 0
    for i in range(n):
        l, c = map(int, input().split())
        # too much
        for j in range(w):
            # 追加あり
            # dps[i][j + ] = min(dps[i][j], dps[i - 1][j])

            # 追加なし
            pass




if __name__ == '__main__':
    main()
