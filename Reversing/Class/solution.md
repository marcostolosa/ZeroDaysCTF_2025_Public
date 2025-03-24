# solution
All we need to do is decompile the .class which can be done using an online tool such as [this](http://www.javadecompilers.com/). Then we recognize that the email is MD5 hashed and its bytes are XOR'd with a static key.

So to reverse this, we would simply MD5 hash `admin@zerodays.ie` and XOR the bytes with the static key, thus revealing the valid key for this.