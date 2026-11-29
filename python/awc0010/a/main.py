import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = map(int, input().split())
    #a_s = [input().split() for _ in range(n)]

    if sum(a_s) > m:
        print('No')
        return

    print('Yes')

if __name__ == '__main__':
    main()
