import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, s, c = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    hp = s
    score = 0
    for i in range(n):
        h, p = map(int, input().split())
        if hp >= h:
            hp -= h
            hp += p
        else:
            score -= c

    print(- score)


if __name__ == '__main__':
    main()
