import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    a = int(input())
    b = int(input())

    print((n - a) % b)

if __name__ == '__main__':
    main()
