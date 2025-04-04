
def main() -> None:
    n = int(input())
    s = input().strip()
    #n, m = map(int, input().split())
    c_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    s_s = [*s]

    cum_left_1s = [0] * (n + 1)
    cum_left_1s[0] = 0
    cum_left_0s = [0] * (n + 1)
    cum_left_0s[0] = 0
    for i in range(1, n + 1):
        if i % 2 == 1: # 1開始なので(1ind奇数行)
            if s_s[i - 1] == '1':
                cum_left_0s[i] = cum_left_0s[i - 1] + c_s[i - 1]
                cum_left_1s[i] = cum_left_1s[i - 1]
            else:
                cum_left_1s[i] = cum_left_1s[i - 1] + c_s[i - 1]
                cum_left_0s[i] = cum_left_0s[i - 1]
        else:
            if s_s[i - 1] == '1': # 1開始なので(0ind偶数行)
                cum_left_1s[i] = cum_left_1s[i - 1] + c_s[i - 1]
                cum_left_0s[i] = cum_left_0s[i - 1]
            else:
                cum_left_0s[i] = cum_left_0s[i - 1] + c_s[i - 1]
                cum_left_1s[i] = cum_left_1s[i - 1]

    cum_right_1s = [0] * (n + 1)
    cum_right_1s[0] = 0
    cum_right_0s = [0] * (n + 1)
    cum_right_0s[0] = 0
    c_s.reverse()
    for i in range(1, n + 1):
        if i % 2 == 0:
            if s_s[i - 1] == '1':
                cum_right_0s[i] = cum_right_0s[i - 1] + c_s[i - 1]
                cum_right_1s[i] = cum_right_1s[i - 1]
            else:
                cum_right_1s[i] = cum_right_1s[i - 1] + c_s[i - 1]
                cum_right_0s[i] = cum_right_0s[i - 1]
        else:
            if s_s[i - 1] == '1':
                cum_right_1s[i] = cum_right_1s[i - 1] + c_s[i - 1]
                cum_right_0s[i] = cum_right_0s[i - 1]
            else:
                cum_right_0s[i] = cum_right_0s[i - 1] + c_s[i - 1]
                cum_right_1s[i] = cum_right_1s[i - 1]

    import pydevd_pycharm
    pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    # 00
    score_min = 100000
    for i in range(n - 1):
        score = 0
        if i % 2 == 0: # 偶数行のこり
            score += cum_left_0s[i]
        else: # 奇数行残り
            score += cum_left_1s[i]

        if (n - i - 2) % 2 == 0: # 偶数行のこり
            score += cum_right_1s[n - i - 2]
        else: # 奇数行残り
            score += cum_right_0s[n - i - 2]

        score_min = min(score_min, score)

    print(cum_left_0s)
    print(cum_left_1s)
    print(cum_right_0s)
    print(cum_right_1s)
    print(s_s)
    print(list(c_s))
    print(score_min)

if __name__ == '__main__':
    main()
