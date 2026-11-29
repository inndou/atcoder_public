import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, l, r, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    ans = 0
    for i in range(n):
        p, k = map(int, input().split())
        if (l <= p <= r) and k <= m:
            ans += 1

    print(ans)
if __name__ == '__main__':
    main()
