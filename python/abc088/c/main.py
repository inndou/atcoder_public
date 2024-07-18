ccs = []
for _ in range(3):
    ccs.append(list(map(int, input().split())))

for a1 in range(101):
    for a2 in range(101):
        for a3 in range(101):
            b1 = ccs[0][0] - a1
            b2 = ccs[1][1] - a2
            b3 = ccs[2][2] - a3

            if ( ccs[0][1] == a1 + b2
                    and ccs[0][2] == a1 + b3
                    and ccs[1][0] == a2 + b1
                    and ccs[1][2] == a2 + b3
                    and ccs[2][0] == a3 + b1
                    and ccs[2][1] == a3 + b2
            ):
                print('Yes')
                exit()



print('No')

