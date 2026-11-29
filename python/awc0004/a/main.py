import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, s, t = map(int, input().split())
    a_s = map(int, input().split())
    #a_s = [input().split() for _ in range(n)]

    a_sum = sum(a_s)

    if (t - s) * 60 >= a_sum:
        print("Yes")
    else:
        print("No")


if __name__ == '__main__':
    main()
