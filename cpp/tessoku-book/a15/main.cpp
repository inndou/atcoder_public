#include <iostream>
#include <map>
#include <algorithm>

int main()
{
    int n;
    std::cin >> n;
    std::map<int, int> as;

    for(int i = 0; i < n; i++)
    {
        int  x;
        std::cin >> x;
        as[i] = x;
    }

    std::sort(as.begin(), as.end());

    int hoge = 3;

}
