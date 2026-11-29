import bisect
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, d = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    xss = []
    for i in range(n):
        x, s = map(int, input().split())
        xss.append((x, s))

    xss.sort(key=lambda x: x[0])
    print(xss)
    xs_cums = []
    cum = 0
    for x, s in xss:
        cum += s
        xs_cums.append((x, cum))
    print(xs_cums)

    for index in range(len(xs_cums)):
        x, s_cum = xs_cums[index]
        _, s = xss[index]
        if index == 0:
            continue

        target_index = bisect.bisect_left(xs_cums, x - d, key=lambda x: x[0])
        if index == target_index:
            continue

        print(target_index, index)

        target_x, target_s_cum = xs_cums[target_index]
        value = xss[index][1] * (s_cum - target_s_cum - s)
        print(target_s_cum, s_cum)

        print(target_x, x, value, xss[index][1])





if __name__ == '__main__':
    main()
