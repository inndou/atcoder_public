import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m, s = map(int, input().split())
    p_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    ans = s
    for i in range(m):
        t, q = map(int, input().split())
        t -= 1
        ans += (p_s[t] * q + 1) // 2

    print(ans)

if __name__ == '__main__':
    main()
