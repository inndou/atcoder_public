import os
import sys
import heapq

if os.path.exists("input.txt") and "PYCHARM_HOSTED" in os.environ:
    sys.stdin = open("input.txt", "r")


def main() -> None:
    # n = int(input())
    n, m = map(int, input().split())
    a_s = list(map(int, input().split()))
    #a_s = [input().split() for _ in range(n)]

    # max max_members
    vote_max = 0
    vote_max_member_que = [] # 最小
    member_votes = [0] * n

    for i in range(m):
        member = a_s[i] - 1
        member_votes[member] += 1
        vote = member_votes[member]

        if vote > vote_max:
            vote_max = vote
            vote_max_member_que = []
            heapq.heappush(vote_max_member_que, member)
            print(member + 1)
        elif vote == vote_max:
            heapq.heappush(vote_max_member_que, member)
            print(vote_max_member_que[0] + 1)
        else:
            print(vote_max_member_que[0] + 1)

if __name__ == '__main__':
    main()
