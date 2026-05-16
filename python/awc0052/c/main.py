import os
import sys

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, s = map(int, input().split())
    #a_s = input().split()
    #a_s = [input().split() for _ in range(n)]

    dps: dict[int, int]= {}
    dps[0] = 0
    for i in range(n):
        v, c = map(int, input().split())
        dp_nexts: dict[int, int]= {}
        for c_pre, v_pre in dps.items():
            # 追加あり
            if c_pre + c <= 10000:
                if c_pre + c in dp_nexts:
                    dp_nexts[c_pre + c] = max(dp_nexts[c_pre + c], v_pre + v)
                else:
                    dp_nexts[c_pre + c] = v_pre + v
            # 追加なし
            if c_pre in dp_nexts:
                dp_nexts[c_pre] = max(dp_nexts[c_pre], v_pre)
            else:
                dp_nexts[c_pre] = v_pre
        dps = dp_nexts

    if s in dps:
        print(dps[s])
    else:
        print(-1)

if __name__ == '__main__':
    main()
