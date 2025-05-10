
from bisect import bisect_left, bisect_right


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = map(int, input().split())
    b_s = map(int, input().split())
    c_s = map(int, input().split())
    #a_s = [input().split() for _ in range(n)]

    a_s = sorted(a_s)
    b_s = sorted(b_s)
    c_s = sorted(c_s)
    ans = 0
    for b in b_s:
        b_ans = bisect_left(a_s, b)
        c_ans = n - bisect_right(c_s, b)
        ans += b_ans * c_ans
        # print(a_s)
        # print(b, b_ans)
        # print(c_s)
        # print(b, c_ans)


    print(ans)


if __name__ == '__main__':
    main()
