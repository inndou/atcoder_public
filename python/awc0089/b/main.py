import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, d, k, c = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    a_s = []
    for i in range(n):
        a, b = map(int, input().split())
        if b == 0:
            a_s.append(a)
        else:
            a_s.append(a - c)
    a_s.sort(reverse=True)
    # print(a_s)
    # print(sum(a_s))
    a_sum = 0
    for index, a in  enumerate(a_s):
        if index == 0:
            a_sum += a
        else:
            a_sum += max(a - k, 0)

    if a_sum < d:
        print('-1')
    else:
        print(a_sum)

if __name__ == '__main__':
    main()
