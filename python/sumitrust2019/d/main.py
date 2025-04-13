import math


def main() -> None:
    n = int(input())
    s = input().strip()
    #n, m = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]
    # print(math.factorial(n))
    # print(math.factorial(len(s) - 3))
    # print(math.factorial(n - (len(s) - 3)))
    # ans = math.factorial(n) / math.factorial(len(s) - 3) / math.factorial(n - (len(s) - 3))

    # import pydevd_pycharm
    # pydevd_pycharm.settrace('localhost', port=18181, stdoutToServer=True, stderrToServer=True)

    nums = [0] * 10
    cums = []
    cums.append(nums.copy())
    for i in range(1, len(s) + 1):
        nums[int(s[i - 1])] += 1
        cums.append(nums.copy())

    num_set = set()
    for i in range(1, len(s) - 1):
        cums_left = cums[i]
        cums_right = []
        for j in range(10):
            cums_right.append(cums[len(s)][j] - cums[i + 1][j])


        for j in range(10):
            if cums_left[j] == 0:
                continue
            for k in range(10):
                if cums_right[k] == 0:
                    continue

                num_set.add(str(j) + s[i] + str(k))

    ans = len(num_set)
    print(ans)

if __name__ == '__main__':
    main()
