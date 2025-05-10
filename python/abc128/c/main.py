
def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    ks_s = [list(map(int, input().split())) for _ in range(m)]
    a_s = list(map(int, input().split()))


    # print(ks_s)
    # print(a_s)

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    ans = 0
    for i in range(1 << n): # switch
        isLightOk = True
        for j in range(m): # light
            k, *s_s = ks_s[j]
            isOnCount = 0
            for l in s_s: # switch
                if ((i >> (l - 1)) & 1) == 1:
                    isOnCount += 1

            if isOnCount % 2 != a_s[j] % 2:
                isLightOk = False
                continue

        if isLightOk == True:
            ans += 1

    print(ans)








if __name__ == '__main__':
    main()
