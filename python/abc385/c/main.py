
n = int(input())
h_s = list(map(int, input().split()))


bill_max = 0
for gap in range(n):
    for start in range(gap):
        count_max = ((n - 1) // gap) + 1
        bill = 1 # 最初は1
        height_before = 0
        for count in range(count_max):
            if(count * gap + start > n - 1):
                continue

            if count == 0:
                bill = 1
                pass
            else:
                if h_s[count * gap + start] == height_before:
                    bill += 1
                else:
                    bill = 1

            height_before = h_s[count * gap + start]
            bill_max = max(bill_max, bill)

if(n == 1):
    print(1)
else:
    print(bill_max)


