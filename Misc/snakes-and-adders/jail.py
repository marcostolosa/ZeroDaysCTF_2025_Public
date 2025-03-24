#!/usr/bin/env python3

import string

BLACKLIST = string.ascii_letters + string.digits

while True:
    inp = input(">>> ")
    blocked = next((word for word in BLACKLIST if word in inp), None)
    if blocked:
        print(f"Blocked: {blocked}")
        continue
    try:
        e = eval(inp, {'globals': {}, '__builtins__': {}})
        print(e) if e != None else ""
    except Exception as e:
        print(e)