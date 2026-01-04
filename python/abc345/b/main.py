import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    x = int(input())

    print((x + 10 - 1) // 10)


if __name__ == '__main__':
    main()
