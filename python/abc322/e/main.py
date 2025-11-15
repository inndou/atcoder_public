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
    dps = [sys.maxsize] * dp_len
    dps[0] = 0
    for i in range(n):
        c, *a_s = input().split()
        s = ''.join(a_s)

        num = convert6to10(s)

        for i in range(dp_len)[::-1]:
            # TODO 6以上の上限をどうする
            # TODO 複雑になるので0padする
            #   引き算はややこしいので足し算にする
            # TODO 最後の桁数をみた場合、ok
            s_i = convert10to6(i, k)
            s_plus = calc_s_plus(s, s_i, k, p)
            s_plus_num = convert6to10(s_plus)

            # TODO 貰うdpでも同様の問題が起きる？ 起きる(進むdpかどうか) memo
            # 追加あり
            dps[s_plus_num] = min(dps[s_plus_num],  dps[i] + int(c))

        # hoge = ''

    ans = sys.maxsize
    for i in range(dp_len):
        num = dps[i]
        if dps[i] != sys.maxsize:
            s = convert10to6(i, k)
            is_ok = True
            for j in range(len(s)):
                if  int(s[j]) < p:
                    is_ok = False
                    break

            if(len(s)) < k:
                is_ok = False

            if is_ok:
                ans = min(ans, num)
                # print(s, num)

    if ans == sys.maxsize:
        print(-1)
    else:
        print(ans)

def calc_s_plus(s: str, s_i: str, k: int, p: int) -> str:
    s = s.rjust(k, '0')
    s_i = s_i.rjust(k, '0')
    s_plus = ''
    for i in range(k):
        # digit = s[i] if i < len(s) else 0 # TODO 右側に0を足している
        # digit_i = s_i[i] if i < len(s_i) else 0
        digit = s[i]
        digit_i = s_i[i]
        s_plus += str(min(int(digit) + int(digit_i), p))

    return s_plus



def convert10to6(n: int, k) -> str:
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
