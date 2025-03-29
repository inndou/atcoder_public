import sys


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    t_s = list(map(int, input().split()))
    # t_s = [input().split() for _ in range(n)]
    t_sum = sum(t_s)

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    dps = [[False] * (t_sum + 1) for _ in range(n + 1)]
    dps[0][0] = True

    for i in range(n + 1): # take
        for j in range(t_sum + 1): # give
            if not dps[i - 1][j]:
                continue

            # 追加あり
            dps[i][j + t_s[i - 1]] = True
            # 追加なし
            dps[i][j] = True

    ans = sys.maxsize
    for value, has_value in enumerate(dps[n]):
        if not has_value:
            continue

        max_value = max(value, t_sum - value)
        ans = min(ans, max_value)

    print(ans)


    hoge = ''

    # TODO 貪欲法
    # t_s.sort(reverse=True)
    #
    # a_sum = 0
    # b_sum = 0
    #
    # for t in t_s:
    #     if a_sum >= b_sum:
    #         b_sum += t
    #     else:
    #         a_sum += t
    #
    # print(max(a_sum, b_sum))



if __name__ == '__main__':
    main()
