#include <bits/stdc++.h>
using namespace std;

int main() {
    int n;
    std::cin >> n;
    std::vector<int> vec(n);
    for (int i = 0; i < n; i++) {
        cin >> vec.at(i);
    }
    int sum = 0;
    for (int i = 0; i < n; i++) {
        sum += vec.at(i);
    }

    int avg = std::floor(sum / n);

    for (int i = 0; i < n; i++) {
        cout << abs(avg - vec.at(i)) << endl;
    }
 };

