import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n, a, b = map(int, input().split())
    s = input()
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    # print(s)

    a_sum = 0
    b_sum = 0
    j = 0
    k = 0
    ans = 0
    for i in range(len(s)):
        while j < n and a_sum < a:
            if j < n and s[j] == 'a':
                a_sum += 1
            j += 1

        if j == n and a_sum < a: j += 1;

        while k < n and b_sum < b:
            if k < n and s[k] == 'b':
                b_sum += 1
            k += 1

        if k == n and b_sum < b: k += 1;

        if  k > j:
            ans += k - j

        # print(i, j, k)

        if s[i] == 'a': a_sum -= 1
        if s[i] == 'b': b_sum -= 1

    print(ans)

if __name__ == '__main__':
    main()

    # TODO 同時にしないで計測できる？
    # TODO memo
