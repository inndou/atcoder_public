import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, k, p = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    dp_len = (6 ** k)
    dps = [-1] * dp_len
    dps[0] = 0
    for i in range(n):
        c, *a_s = input().split()
        # print(c)
        # print(a_s)
        s = ''.join(a_s)
        # print(s)

        num = convert6to10(s)

        for i in range(dp_len):
            if 0 <= i - num < len(dps) and dps[i - num] >= 0:
                # 追加あり
                dps[i] = max(dps[i],  dps[i - num] + int(c))

                # 追加なし
                dps[i] = max(dps[i],  dps[i - num])

    for i in range(dp_len):
        num = dps[i]
        if dps[i] >= 0:
            s = convert10to6(i)
            print(s, num)



def convert10to6(n: int) -> str:
    s = ''
    while n > 0:
        s = str(n % 6) + s
        n //= 6

    return s



def convert6to10(s: str) -> int:
    num = 0
    for i in range(len(s)):
        num = num * 6 + int(s[i])
        # num += int(s[len(s) - i - 1]) * mul
        # mul *= 6

    return num





if __name__ == '__main__':
    main()
