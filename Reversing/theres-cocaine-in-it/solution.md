# solution
Easy one to start: password protected .zip file, using zip2john and rockyou.txt with john the
ripper will get you the .zip file password ‘craggy’. Reveals x.pdf. Using Didier Stevens
pdf-parser.py (python2.7) we can extract the obfuscated .js inside the .pdf and then get the flag
using the obfuscator.io deobfuscator and js fiddle.