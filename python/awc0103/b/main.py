import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    a_sum = 0
    b_sum = 0
    for i in range(n):
        a, b = map(int, input().split())
        a_sum += a
        b_sum += b

    print(min(a_sum, b_sum))


if __name__ == '__main__':
    main()
