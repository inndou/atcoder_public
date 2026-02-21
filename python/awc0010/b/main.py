import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    d_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    ans = 0
    d_pre = sys.maxsize
    for i in range(n):
        d = d_s[i]
        if  d_pre >= d:
            ans += d
        else:
            ans += (d // 2)
        d_pre = d

    print(ans)

if __name__ == '__main__':
    main()
