import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    for i in range(n):
        x = int(input())
        if i == k - 1:
            print((x - 1))


if __name__ == '__main__':
    main()
