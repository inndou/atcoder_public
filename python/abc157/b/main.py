
aas = []
cards = []
for i in range(3):
    a = input()
    aas.append(list(map(int, a.split(' '))))
    cards.append([False, False, False])

n = int(input())

bbs = []
for i in range(n):
    b = int(input())
    bbs.append(b)

for i in range(n):
    b = bbs[i]

    for j in range(3):
        for k in range(3):
            if aas[j][k] == b:
                cards[j][k] = True


    for j in range(3):
        is_bingo = True
        for k in range(3):
            if(not cards[j][k]):
                is_bingo = False
                break

        if is_bingo:
            print('Yes')
            exit()

    for k in range(3):
        is_bingo = True
        for j in range(3):
            if(not cards[j][k]):
                is_bingo = False
                break

        if is_bingo:
            print('Yes')
            exit()

    if cards[0][0] and cards[1][1] and cards[2][2]:
        print('Yes')
        exit()

    if cards[0][2] and cards[1][1] and cards[2][0]:
        print('Yes')
        exit()


print('No')