import sys


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    t_max = 10 ** 5 + 1

    txas = {}
    for i in range(n):
        t, x, a = map(int, input().split())
        txas[t] = [x, a]

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    dps = [[-sys.maxsize] * 5 for _ in range(t_max)]
    dps[0][0] = 0
    # 開始0
    for t_cur in range(1, t_max):

        x = -1
        a = -1
        if t_cur in txas:
            x, a = txas[t_cur]

        for pos_cur in range(5): # 貰う
            score = 0
            if pos_cur == x:
                score = a

            if pos_cur == 0:
                dps[t_cur][pos_cur] = max(dps[t_cur][pos_cur], dps[t_cur - 1][pos_cur + 1] + score)
                dps[t_cur][pos_cur] = max(dps[t_cur][pos_cur], dps[t_cur - 1][pos_cur] + score)
            elif pos_cur == 4:
                dps[t_cur][pos_cur] = max(dps[t_cur][pos_cur], dps[t_cur - 1][pos_cur] + score)
                dps[t_cur][pos_cur] = max(dps[t_cur][pos_cur], dps[t_cur - 1][pos_cur - 1] + score)
            else:
                dps[t_cur][pos_cur] = max(dps[t_cur][pos_cur], dps[t_cur - 1][pos_cur + 1] + score)
                dps[t_cur][pos_cur] = max(dps[t_cur][pos_cur], dps[t_cur - 1][pos_cur] + score)
                dps[t_cur][pos_cur] = max(dps[t_cur][pos_cur], dps[t_cur - 1][pos_cur - 1] + score)


    print(max(dps[t_max- 1]))

if __name__ == '__main__':
    main()
