import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, l, r = map(int, input().split())
    t_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    j = 0
    for i in range(n):
        while j < n and 



if __name__ == '__main__':
    main()
