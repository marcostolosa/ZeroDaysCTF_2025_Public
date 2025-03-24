# solution

Just recover the initial seed state from the output and then use this to predict future values.

```python
from pwn import *
import binascii
import hashlib
import struct

p = remote("127.0.0.1", 2504)

nums = []

for i in range(4):
    num = int(p.recvline().strip().decode())
    nums.append(num)

o = ""
for n in nums:
    recovered = struct.pack('>Q', n).hex()
    o += recovered


num = int(hashlib.sha256(binascii.unhexlify(o)).hexdigest()[:16], 16)
p.sendline(str(num).encode())
print(p.recvline())
```