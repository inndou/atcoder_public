import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    ans = 0
    for i in range(n):
        a, b = map(int, input().split())
        if a + b > 0:
            ans += (a + b + k - 1) // k

    print(ans)


if __name__ == '__main__':
    main()
