
def generatePrimes(n: int):
    is_primes: list[bool] = [True] * (n + 1)
    is_primes[0] = False
    is_primes[1] = False
    for i in range(2, n): # TODO scrt(n)
        if is_primes[i]:
            for j in range(i * i, n, i):
                is_primes[j] = False

    results: list[int] = []
    for i in range(2, n):
        if is_primes[i]:
            results.append(i)

    return results

def primeFactorization(n: int):
    factors = {}
    primes = generatePrimes(n)

    for prime in primes:
        if n % prime == 0:
            if prime in factors: # TODO シンプルある？
                factors[prime] += 1
            else:
                factors[prime] = 1

            n = n // prime

    return factors





def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    # resutls = primeFactorization(n)
    # print(*resutls)

    ans_total = 0

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)
    for i in range(n + 1):
        ans = 0
        for j in range(1, i + 1):
            if i % j == 0 and j % 2 == 1:
                ans += 1

        if ans == 8:
            ans_total += 1

    print(ans_total)

if __name__ == '__main__':
    main()
























