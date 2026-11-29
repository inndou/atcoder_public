import itertools
import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    h, w = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    graph_a_s = []
    for y in range(h):
        graph_a_s.append(list(map(int, input().split())))
    graph_b_s = []
    for y in range(h):
        graph_b_s.append(list(map(int, input().split())))

    h_index_s = list(itertools.permutations(range(h)))
    w_index_s = list(itertools.permutations(range(w)))

    # h_index_s = [[0, 2, 1, 3]]
    # w_index_s = [[0, 2, 1, 4, 3]]

    is_match_complete = False
    h_index_complete = []
    w_index_complete = []
    for h_index in h_index_s:
        for w_index in w_index_s:
            is_match = True
            for i in range(h):
                for j in range(w):
                    if graph_b_s[i][j] != graph_a_s[h_index[i]][w_index[j]]:
                        is_match = False
                        break

                if not is_match:
                    break

            if is_match:
                is_match_complete = True
                h_index_complete = h_index
                w_index_complete = w_index
                break

        if is_match_complete:
            break


    ans = 0
    if is_match_complete:
        h_list = list(h_index_complete)
        for i in range(h):
            j = i
            while j < h:
                if h_list[i] > h_list[j]:
                    h_list[i], h_list[j] = h_list[j], h_list[i]
                    ans += 1
                j += 1

        w_list = list(w_index_complete)
        for i in range(w):
            j = i
            while j < w:
                if w_list[i] > w_list[j]:
                    w_list[i], w_list[j] = w_list[j], w_list[i]
                    ans += 1
                j += 1
        print(ans)



    else:
        print(-1)



# a_s = input().split()


if __name__ == '__main__':
    main()

























