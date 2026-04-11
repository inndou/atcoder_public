import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    p_s = list(map(int, input().split()))
    w_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    # print(p_s)

    min_max = [{'min': sys.maxsize, 'max': -sys.maxsize} for i in range(n)]
    w_sums = w_s.copy()
    for i in range(1, n)[::-1]:
        p = p_s[i - 1] - 1
        w = w_sums[i]
        w_sums[p] += w
        min_max[p]['min'] = min(min_max[p]['min'], w)
        min_max[p]['max'] = max(min_max[p]['max'], w)
        # print(i)

    ans = 0
    for i in range(n):
        w_min = min_max[i]['min']
        w_max = min_max[i]['max']
        ans = max(ans, w_max - w_min)

    print(ans)


    # print(w_s)
    # print(w_sums)
    # print(min_max)

if __name__ == '__main__':
    main()
