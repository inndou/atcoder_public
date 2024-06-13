
fn main() {
    proconio::input! {
        a: usize, // TODO 型
        b: usize,
    };
    for c in 0..256 { // TODO for文
        if a ^ c == b { // TODO if文
            println!("{}", c); // TODO
            return;
        }
    }
}