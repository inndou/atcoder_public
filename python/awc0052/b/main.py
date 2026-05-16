import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    for i in range(n - (k % n), n):
        print(i + 1)
    for i in range(n - (k % n)):
        print(i + 1)


if __name__ == '__main__':
    main()
