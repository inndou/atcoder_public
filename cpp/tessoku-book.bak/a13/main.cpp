#include <iostream>
using namespace std;

int main()
{
    int n, k;
    cin >> n >> k;

    int as[100000];
    for(int i = 0; i < n; i++)
    {
        cin >> as[i];
    }

    int j = 0;
    long ans = 0;
    for(int i = 0; i < n; i++)
    {
        while (n > j && as[j] - as[i] <= k)
        {
            j++;
        }

        if(j < i)
        {
            j++;
        } else
        {
            ans += j - i - 1;
        }
    }

    cout << ans << endl;
}

