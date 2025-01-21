#include <iostream>
#include <set>

int main()
{
    int q;
    std::cin >> q;

    std::set<int> cards;
    for(int i = 0; i < q; i++)
    {
        int query;
        int x;
        std::cin >> query >> x;
        if(query == 1) {
            cards.insert(x);
        } else if (query == 2) {
            cards.erase(x);
        } else
        {
            auto itl = cards.lower_bound(x);
            if(itl != cards.end()){
                std::cout << *itl << std::endl;
            }else{
                std::cout << -1 << std::endl;
            }
            // std::cout << *cards.begin();
        }
    }
}

