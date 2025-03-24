# solution
We can read app.py by just requesting `../app`

Then we have full source. We can kind of tell from the source along with the challenge description that leaking environment variables would give us the discord token.

But we can only read files containing a "." due to the glob.

The solution is to abuse the extension to make a negative group.

`!show ../../../../proc/self/enviro[!.]`