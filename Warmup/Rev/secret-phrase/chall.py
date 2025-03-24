def wrong_password():
    print("Wrong password!")
    quit()

password = input("Please enter the secret phrase: ")

if len(password) != 22:
    wrong_password()

if not password.startswith("ZeroDays{") or not password.endswith("}"):
    wrong_password()

remaining_password = password[9:-1]

rotated_password = "".join([chr(ord(char)+3) for char in remaining_password])

if rotated_password != "gulqnbgulqn$":
    wrong_password()

print(f"You have successfully found the password: {password}")
