
def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]


    mod = 998244353
    ans = 0
    # for i in range(n - 1):
    #     for j in range(i + 1, n):
    #         a = int(str(a_s[i]) + str(a_s[j])) % mod
    #         ans = (ans + a) % mod

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    digits = {}
    for i, a in enumerate(a_s):
        a_len = len(str(a))
        if a_len in digits:
            digits[a_len] += 1
        else:
            digits[a_len] = 1

    cums = [0] * (n + 1)
    cums[0] = 0
    for i in range(1, n + 1):
        cums[i] = (cums[i - 1] + a_s[i - 1]) % mod

    # print(digits)
    # print(cums)
    ans = 0
    for i in range(n - 1):
        a = a_s[i]
        digits[len(str(a))] -= 1
        for a_len, cnt in digits.items():
            ans = (ans + (((a % mod) * (10 ** a_len % mod) * cnt) % mod)) % mod

        ans = (ans + (cums[n] - cums[i + 1]) % mod) % mod

    print(ans)



if __name__ == '__main__':
    main()
