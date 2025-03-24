# Solution
## Part 1
start as layperson
need to access curate account
password.txt in /home/curate/ directory
su curate  and use password from txt
cat flag1.txt in curate directory

## Part 2
curate account need to access priest account
curate can sudo -u as priest
sudo -u priest bash
cat flag2.txt in priest directory

## Part 3
priest need access to bishop
bishop .ssh folder is writeable, write a key and ssh to localhost as bishop
cat flag3.txt in bishop directory