import heapq
from heapq import heappush


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    a_s.sort()
    a_set = set(a_s)

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)


    j = 0
    ans = 0
    for i in range(1, len(a_s) + 1):
        if i in a_set:
            ans += 1
            j += 1
            if j == len(a_s):
                break
            else:
                continue

        j += 2
        if j == len(a_s):
            ans += 1
            break
        elif j > len(a_s):
            break
        else:
            ans += 1


    print(ans)

if __name__ == '__main__':
    main()
