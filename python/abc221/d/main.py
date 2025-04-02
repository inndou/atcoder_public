from typing import Mapping



def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    dists  = {} # TODO 型ヒント
    for _ in range(n):
        a, b = map(int, input().split())
        # 2, 3
        if a - 1 in dists:
            dists[a - 1] += 1 # 1
        else:
            dists[a - 1] = 1

        if a + b - 1 in dists:
            dists[a + b - 1] -= 1 # 4
        else:
            dists[a + b - 1] = -1

    sorted_dicts = sorted(dists.items())
    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    num_days = [0] * n
    day_pre = -1
    num_sum = 0
    # print(sorted_dicts)
    for day_cur, num in sorted_dicts:
        if day_pre == -1:
            day_pre = day_cur
            num_sum += num
            continue
        day = day_cur - day_pre
        day_pre = day_cur
        num_days[num_sum - 1] += day
        num_sum += num
        # print(day, num_sum)

    print(*num_days)

if __name__ == '__main__':
    main()





