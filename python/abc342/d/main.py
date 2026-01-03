import os
import sys
from collections import defaultdict


if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")



def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = map(int, input().split())
    #a_s = [input().split() for _ in range(n)]

    # 計算量
    #  n ** 2
    # エラトステネスの篩 n ** loglog(n)
    # 素因数分解 n ** エラトステネスの篩

    a_max = 2 * 10 ** 5 + 1
    small_price_factors = generate_small_prime_factors(a_max)
    dists = defaultdict(int)
    for a in a_s:
        if a == 0:
            dists[0] += 1
        else:
            prime_factors = prime_factorization_from_small_prime_factors(small_price_factors, a)
            key = 1
            for prime_factor, cnt in prime_factors.items():
                if cnt % 2 == 1:
                    key *= prime_factor

            dists[key] += 1

    ans = 0
    for key, cnt in dists.items():
        if key == 0:
            ans += cnt * (n - cnt) + cnt * (cnt - 1) // 2
        else:
            ans += cnt * (cnt - 1) // 2

    print(ans)




def generate_small_prime_factors(n: int)-> list[int]:
    small_prime_factors = list(range(n + 1))
    i = 2
    while i * i <= n:
        if small_prime_factors[i] == i:
            j = i * i
            while j <= n:
                if small_prime_factors[j] == j:
                    small_prime_factors[j] = i
                j += i
        i += 1
    return small_prime_factors

def prime_factorization_from_small_prime_factors(small_prime_factors: list[int], n: int) -> dict:
    factors = defaultdict(int)
    while n > 1:
        factor = small_prime_factors[n]
        n //= small_prime_factors[n]
        factors[factor] += 1

    return factors


if __name__ == '__main__':
    main()
