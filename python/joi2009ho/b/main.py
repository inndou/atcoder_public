
from bisect import bisect_left

def main() -> None:
    d = int(input())
    n = int(input())
    m = int(input())
    ds: list[int] = [0]
    for i in range(n - 1):
        ds.append(int(input()))
    ds.append(d)
    ks: list[int] = []
    for i in range(m):
        ks.append(int(input()))
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    ds.sort()

    # print(ds)
    ans = 0
    for k in ks:
        key = bisect_left(ds, k)
        # print(key)
        if abs(ds[key] - k) > abs(ds[key - 1] - k):
            ans += abs(ds[key - 1] - k)
        else:
            ans += abs(ds[key] - k)

    print(ans)


if __name__ == '__main__':
    main()
