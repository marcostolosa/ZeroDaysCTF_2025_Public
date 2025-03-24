#!/usr/bin/env python3
from pwn import *
import ctypes


exe = './chall'

elf = context.binary = ELF(exe)
context.terminal = ['alacritty', '-e', 'zsh', '-c']

#context.log_level= 'DEBUG'

def start(argv=[], *a, **kw):
    if args.GDB:  # Set GDBscript below
        return gdb.debug([exe] + argv, gdbscript=gdbscript, *a, **kw)
    elif args.REMOTE:  # ('server', 'port')
        return remote(sys.argv[1], sys.argv[2], *a, **kw)
    else:  # Run locally
        return process([exe] + argv, *a, **kw)

gdbscript = '''
tbreak main
continue
'''.format(**locals())



### helper ###


#### Exploit starts here ####

io = start()


libc = ctypes.CDLL("libc.so.6")


def flip():
    libc = ctypes.CDLL("libc.so.6")
    current_time = libc.time(None)
    k = 0x543344
    seed = current_time ^ k
    libc.srand(seed)
    result = libc.rand() % 2
    return result;


for i in range(100):
    result = flip()
    print(result)
    if result == 0:
        io.sendlineafter(b':',b'h')
        io.recvuntil(b'anymore."')
        print(io.recvlines(2)[1])
        sleep(1)
    else:
        io.sendlineafter(b':',b't')
        io.recvuntil(b'anymore."')
        print(io.recvlines(2)[1])
        sleep(1) 





io.interactive()
