import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, q = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_sum = sum(a_s)
    for i in range(q):
        d = int(input())
        d -= 1
        a = a_s[d]
        a_sum -= a
        print(a_sum)


if __name__ == '__main__':
    main()
