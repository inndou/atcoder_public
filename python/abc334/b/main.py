import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    a, m, l, r = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    if l == m == r:
        ans = 1
    elif l <= m <= r:
        ans = (r - a) // m + (a - l) // m + 1
    elif m < l:
        if (l - a) % m == 0:
            ans = (r - a) // m - (l - a) // m + 1
        else:
            ans = (r - a) // m - (l - a) // m
    else:
        # 引き算する方は丁度の場合、含まない
        if (a - r) % m == 0:
            ans = (a - l) // m - (a - r) // m + 1
        else:
            ans = (a - l) // m - (a - r) // m


    print(ans)

if __name__ == '__main__':
    main()
