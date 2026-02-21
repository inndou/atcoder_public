import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, t = map(int, input().split())

    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]


    sum = 0
    for i in range(n):
        a, b = map(int, input().split())
        sum += max(0, a - (b * t))

    print(sum)


if __name__ == '__main__':
    main()
