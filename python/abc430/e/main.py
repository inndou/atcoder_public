import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    t = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    mod = 2147483647
    base = 10

    for i in range(t):
        a = input()
        b = input()
        # print(a)
        # print(b)
        length = len(a)
        length2 = len(a) * 2

        a2s = a + a
        b2s = b + b

        ten_to_powers = [0] * (length2 + 1)
        ten_to_powers[0] = 1
        for j in range(1, length2 + 1):
            ten_to_powers[j] = ten_to_powers[j - 1] * base % mod

        full_hash_as = [0] * (length2 + 1)
        for j in range(1, length2 + 1):
            full_hash_as[j] = (full_hash_as[j - 1] * base + int(a2s[j - 1])) % mod

        full_hash_bs = [0] * (length2 + 1)
        for j in range(1, length2 + 1):
            full_hash_bs[j] = (full_hash_bs[j - 1] * base + int(b2s[j - 1])) % mod


        # print(full_hash_bs)

        hash_a = full_hash_as[length]
        # print(hash_a)
        is_match = False
        for i in range(1, length + 1)[::-1]:
            hash_b = (full_hash_bs[length + i] - full_hash_bs[i] * ten_to_powers[length]) % mod
            # print(hash_b)
            if hash_b == hash_a:
                print(length - i)
                is_match = True
                break

        if not is_match:
            print(-1)

if __name__ == '__main__':
    main()
