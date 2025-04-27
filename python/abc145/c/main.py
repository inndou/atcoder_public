from itertools import combinations, permutations


def main() -> None:
    n = int(input())
    #n, m = map(int, input().split())
    #a_s = input().split()
    xy_s = [list(map(int ,input().split())) for _ in range(n)]

    dist_sum = 0
    count = 0
    for i in permutations(xy_s, n): # TODO
        dist = 0
        for j in range(1, len(i)):
            x1, y1 = i[j - 1]
            x2, y2 = i[j]
            dist += ((x1 - x2) ** 2 + (y1 - y2) ** 2) ** (1/2)

        # print(dist)
        dist_sum += dist
        count += 1
    print(dist_sum / count)

if __name__ == '__main__':
    main()
