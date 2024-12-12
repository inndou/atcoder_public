
#include <iostream>
#include <vector>
using namespace std;

int n, k;

bool judge(int mid, vector<int> &as, int k)
{
    long paper = 0;
    for(int i = 0; i < n; i++)
    {
        paper += mid / as[i];
    }
    if(paper >= k)
    {
        return true;
    } else
    {
        return false;
    }
}

int main()
{
    std::cin >> n >> k;

    vector<int> as(n);
    for(int i = 0; i < n; i++)
    {
        cin >> as.at(i);
    }

    int ng = -1;
    int ok = 1000000000;
    while (ok - ng > 1)
    {
        int mid = (ok + ng) / 2;
        if(judge(mid, as, k) == true)
        {
            ok = mid;
        } else
        {
            ng = mid;
        }
    }

    cout << ok << endl;
}

