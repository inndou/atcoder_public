import re

s = input()

ans = re.sub(" +", ',', s)

print(ans)