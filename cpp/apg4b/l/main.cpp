#include<iostream>
using namespace std;

int main(){
  int n, a;
  cin >> n;
  cin >> a;

  for(int i = 0; i < n; i++){
    string op;
    int b;
    cin >> op >> b;
    if(op == "+") {
      a += b;
    } else if(op == "-") {
      a -= b;
    } else if(op == "*") {
      a *= b;
    } else if(op == "/") {
      if(b == 0) {
        cout << "error" << endl;
        return 0;
      }
      a /= b;
    }
      cout << (i + 1) << ':' << a << endl;
  }

  return 0;
}