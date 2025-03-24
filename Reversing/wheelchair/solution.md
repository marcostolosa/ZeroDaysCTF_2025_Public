# solution

A little trickier. I’ve used Movfuscator on the binary so unless they have a working build of
Demovfuscator, this will be trickier. Solvable without that though, it requires dumping the
process memory by running the following:

`ps -aux`
`cat /proc/<pid>/maps`
`sudo gdb --pid <pid>`
`(gdb) dump memory wheelchair_1.dump <start of mapped section 1> <end of mapped section 1>`
`(gdb) dump memory wheelchair_2.dump <start of mapped section 2> <end of mapped section 2>`
`(gdb) dump memory wheelchair_3.dump 0x0805b000 0x08605000`
`(gdb) dump memory wheelchair_4.dump 0x08605000 0x08805000`

A little googling based around the phrases “dump process memory strings linux” leads to this
page with the chosen answer being the correct workflow.
https://serverfault.com/questions/173999/dump-a-linux-processs-memory-to-file
And then, the player just needs to grep the dump files for the one string that isn’t present in the
program output. A little cruel, I know. >:)