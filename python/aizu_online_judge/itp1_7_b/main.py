
for _ in range(100):
    n, x = map(int, input().split())
    if n == 0:
        break

    ans_set = set()
    for i in range(1, n + 1):
        for j in range(1, n + 1):
            for k in range(1, n + 1):
                if i + j + k == x and i != j and j != k and k != i:
                    # print(i, j, k)
                    tmp1 = sorted([i, j, k])
                    tmp2 = [str(i) for i in tmp1]
                    ans_set.add(' '.join(tmp2))


    print(len(ans_set))

