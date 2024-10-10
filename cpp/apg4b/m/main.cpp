#include<iostream>
using namespace std;

int main(){
  string s;
  cin >> s;
  int s_length = s.size();


  int value;
  char og = '+';
  int ans = 0;
  for(int i = 0; i < s_length; i++){
    if(i % 2 == 0) {
      if(og == '+') {
        ans += s.at(i) - '0';
      } else {
        ans -= s.at(i) - '0';
      }
    } else {
      og = s.at(i);
    }
  }

  cout << ans << endl;

  return 0;
}
