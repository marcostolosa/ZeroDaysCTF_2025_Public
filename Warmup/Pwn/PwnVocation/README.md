# Vocation for Pwn

This is your calling for pwn?

---
This challenge will serve as a intro to "Pwn" or "Binary Exploitation" 

For these challenges you will be giving a compiled binary that has vulnerabilities. Your goal is to find these vulnerabilities, exploit them and get the flag.

The flag will be on the remote instance of the challenge. You should aim to solve these challenges locally before you attempt to exploit the remote version.

For tools, you will want some type of debugger (gdb) plugins like [pwndbg](https://github.com/pwndbg/pwndbg) or [gef](https://github.com/hugsy/gef) are recommended.

Sometimes you will also be given the c code along with the binary. This will help you understand find the vulnerabilities. If you only have the compiled binary, a tool to analyse this will be needed. Ghidra, IDA, Binary Ninja are a few to mention. Online Decompiler (that has some of those tools): https://dogbolt.org/

[Pwntools](https://docs.pwntools.com/en/stable/) is python library to aid in exploit development. 

Attached in this challenge is:

chall.c - the source code for this challenge

chall -  the compiled version of that.

exploit.py - an example of how to interact with the binary and remote server using pwntools.

Your goal for this challenge is to exploit the bug within the code to get the flag. 
