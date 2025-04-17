
def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    #a_s = input().split()
    ks_s = [list(map(int, input().split())) for _ in range(m)]
    a_s = list(map(int, input().split()))


    # print(ks_s)
    # print(a_s)

    ans = 0
    for i in range(1 << m):
        isOns = [0] * m
        for j in range(m):
            if (i >> j & 1) == 1:
                k, *s_s = ks_s[j]
                for k in s_s:
                    isOns[k - 1] += 1


        isOk = True
        for j in range(m):
            if a_s[j] % 2 != isOns[j]:
                isOk = False

        if isOk == True:
            ans += 1
        # print(isOns)

    print(ans)








if __name__ == '__main__':
    main()
