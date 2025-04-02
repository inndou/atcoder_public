#include <iostream>
using namespace std;

int main()
{
    int n, d;
    cin >> n;
    int as[n];
    for(int i = 0; i < n; i++)
    {
        cin >> as[i];
    }

    // maxの累積和を前後から作成
    int cum_lefts[n + 1];
    for(int i = 0; i < n + 1; i++) cum_lefts[i] = 0;
    int cum_rights[n + 1];
    for(int i = 0; i < n + 1; i++) cum_rights[i] = 0;
    for(int i = 0; i < n; i++)
    {
        cum_lefts[i + 1] = max(cum_lefts[i], as[i]);
    }
    for(int i = 0; i < n; i++)
    {
        cum_rights[i + 1] = max(cum_rights[i], as[n - i - 1]);
    }


    cin >> d;

    for(int i = 0; i < d; i++)
    {
        int l, r;
        cin >> l >> r;
        cout << max(cum_lefts[l - 1], cum_rights[n -r]) << endl;
    }
}
