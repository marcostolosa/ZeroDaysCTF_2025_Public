# solution

We just need to unpickle each part and send it back 100 times, then the flag will be displayed.

You can safely do this by base64 decoding and slicing, but where is the fun in that! Use **pickle** and before we return the flag we will send a payload which uses the `webbrowser` module to open a rickroll.

```python
from pwn import *
import base64
import pickle
import sys

ip = sys.argv[1]
port = sys.argv[2]

p = remote(ip, port)

while True:
	payload = pickle.loads(base64.b64decode(p.recvline().strip()))
	print(payload)
	print(p.recv())
	p.sendline(payload)
```