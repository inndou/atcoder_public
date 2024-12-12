#include <iostream>
using namespace std;
int main()
{
    int x, n;
    std::cin >> n >> x;

    int A[n];
    for(int i = 0; i < n; i++)
    {
        cin >> A[i];
    }

    int ok = -1;
    int ng = n;
    while (ng - ok > 1)
    {
        int mid = (ok + ng) / 2;
        if(A[mid] <= x)
        {
            ok = mid;
        } else
        {
            ng = mid;
        }
    }

    cout << (ok + 1) << endl;
}
