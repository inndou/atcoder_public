import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_s.sort()

    if(len(a_s) == 1):
        print(0)
        return

    if n % 2 == 0:
        one = a_s[n//2:]
        two = a_s[:n//2]
    else:
        one = a_s[n//2 + 1:]
        two = a_s[:n//2]

    arr = []
    for i in range(0, (n // 2) * 2):
        if i % 2 == 0:
            arr.append(one[i // 2])
        else:
            arr.append(two[i // 2])

    if n % 2 != 0:
        if abs(arr[0] - a_s[n//2]) > abs(arr[n - 2] - a_s[n//2]):
            arr.insert(0, a_s[n // 2])
        else:
            arr.append(a_s[n//2])

    ans = 0
    for i in range(n - 1):
        ans += abs(arr[i] - arr[i + 1])
    print(ans)

if __name__ == '__main__':
    main()
