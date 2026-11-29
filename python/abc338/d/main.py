import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    x_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    imos_nums = [0] * (2 * n)
    imos_dists = [0] * (2 * n)
    dist_sum = 0
    for i in range(m - 1):
        x_pre = x_s[i] - 1
        x_cur = x_s[i + 1] - 1
        if x_pre > x_cur: # x_curが常に大きい(右)
            x_pre, x_cur = x_cur, x_pre

        dist = x_cur - x_pre
        if dist > n // 2:
            x_pre = x_cur
            x_cur = x_pre + n - dist

        dist = x_cur - x_pre # distを更新したことによるdistの更新
        dist_sum += dist

        imos_nums[x_pre] += 1
        imos_dists[x_pre] += dist
        imos_nums[x_cur] -= 1
        imos_dists[x_cur] -= dist

    # print(imos_nums)
    # print(imos_dists)

    cum_nums = [0] * (2 * n + 1)
    cum_dists = [0] * (2 * n + 1)
    for i in range(1, 2 * n + 1):
        cum_nums[i] = cum_nums[i - 1] + imos_nums[i - 1]
        cum_dists[i] = cum_dists[i - 1] + imos_dists[i - 1]

    # print(cum_nums)
    # print(cum_dists)

    # cum_numsの最小
    cum_num_compacts = [0] * n
    cum_dist_compacts = [0] * n
    for i in range(1, 2 * n + 1):
        cum_num_compacts[i % n] += cum_nums[i]
        cum_dist_compacts[i % n] += cum_dists[i]

    # min_numではなくmin_distが重要
    min_cost = sys.maxsize
    for i in range(n):
        cost = n * cum_num_compacts[i] - 2 * cum_dist_compacts[i]
        if cost < min_cost:
            min_cost = cost
    # min_dist = sys.maxsize
    # min_index = -1
    # for i in range(n):
    #     if cum_dist_compacts[i] < min_dist:
    #         min_dist = cum_dist_compacts[i]
    #         min_index = i
    # min_num = cum_num_compacts[min_index]


    # print(min_num)
    # print(min_dist)
    # print(min_dist)
    # print(n * min_num - min_dist * 2)
    # print(dist_sum + (n * min_num - min_dist * 2))
    print(dist_sum + min_cost)


    # print(cum_num_compacts)
    # print(cum_dist_compacts)



if __name__ == '__main__':
    main()
