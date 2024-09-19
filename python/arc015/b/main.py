
n = int(input())

ans = [0] * 6
for _ in range(0, n):
    maxt, mint = map(float, input().split())

    if maxt >= 35:
        ans[0] += 1
    if maxt >= 30 and maxt < 35:
        ans[1] += 1
    if maxt >= 25 and maxt < 30:
        ans[2] += 1
    if mint >= 25:
        ans[3] += 1
    if mint < 0 and maxt >= 0:
        ans[4] += 1
    if maxt < 0:
        ans[5] += 1

print(*ans)

