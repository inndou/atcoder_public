import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, t = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]


    ans = sys.maxsize
    for i in range(n):
        ans = min(ans, t % a_s[i])
    print(ans + t)


if __name__ == '__main__':
    main()
