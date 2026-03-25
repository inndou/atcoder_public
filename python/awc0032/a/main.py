import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, r = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    ans = 0
    for i in range(n):
        x, y, p, q = map(int, input().split())
        if (x - p) ** 2 + (y - q) ** 2 <= r ** 2:
            ans += 1

    print(ans)

if __name__ == '__main__':
    main()
