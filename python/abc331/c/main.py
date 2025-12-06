import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    b_s = a_s.copy()
    a_s.sort(key=lambda x: -x)
    # print(*a_s)

    # numPre = -1
    # numCnt = 0
    dists = {}
    for numCur in a_s:
        if numCur in dists:
            dists[numCur] += numCur
        else:
            dists[numCur] = numCur

        # if numPre != -1 and numCur != numPre:
        #     if numPre in dists:
        #         dists[numPre] += numPre
        #     else:
        #         dists[numPre] = numPre
        # else:
        #     pass
        #     # numCnt += 1
        #
        # numPre = numCur

    # if numPre in dists:
    #     dists[numPre] += numPre
    # else:
    #     dists[numPre] = 0

    # print(dists)

    sorted_dists = sorted(dists.items(), key=lambda x: -x[0])

    cums = {}
    cntTotal = 0
    for num, cnt in sorted_dists:
        if num in cums:
            cums[num] += cntTotal
        else:
            cums[num] = cntTotal
        cntTotal += cnt


    anss = []
    for a in b_s:
        anss.append(cums[a])

    print(*anss)




if __name__ == '__main__':
    main()




















