
from itertools import permutations

def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    p_s = input().split()
    q_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    p = ''.join(p_s)
    q = ''.join(q_s)
    a = 0
    b = 0
    for key, value in enumerate(permutations(range(1, n + 1))):
        value = ''.join(list(map(str, value)))
        if p == value:
            a = key
        if q == value:
            b = key

    # print(a)
    # print(b)
    print(abs(a - b))

if __name__ == '__main__':
    main()
