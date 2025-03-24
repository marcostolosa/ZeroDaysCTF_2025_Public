Challenge was created with:
```sh
cat original.bf | sed 's/>/ DRINK /g;s/\+/ ARSE /g;s/-/ FECK /g;s/\[/ GIRLS /g;s/</ BRICK /g;s/\./ OFF /g;s/\]/ WHAT /g' | sed 's/ \+/ /g'
```
So to reverse the process:
```sh
cat file.txt | sed 's/ *DRINK */>/g;s/ *ARSE */\+/g;s/ *FECK */-/g;s/ *GIRLS */\[/g;s/ *BRICK */</g;s/ *OFF */\./g;s/ *WHAT */\]/g'
```
Then just run it in an interpeter like https://copy.sh/brainfuck/
