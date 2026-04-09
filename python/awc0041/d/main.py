import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    abs = []
    for i in range(n):
        a, b = map(int, input().split())
        abs.append((b, a))

    abs.sort()

    a_cums = [0] * (n + 1)
    for i in range(0, n)[::-1]:
        a_cums[i] = a_cums[i + 1] + abs[i][1]

    print(abs)
    print(a_cums)
    ans = 0
    for i in range(n):
        b_min = abs[i][0]
        a_sum = a_cums[i]
        print(b_min, a_sum)
        ans = max(ans, b_min * a_sum)
    print(ans)



if __name__ == '__main__':
    main()
