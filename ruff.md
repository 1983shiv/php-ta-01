How this given code work

step 1: Run a try/catch block -> which call a function and echo the success message.

Step 2: function registerUser receive input username and email
    2.1 validate input
    2.2 save Username and email to a file
    2.3 send email confirmation to given email with username in the body

1. Follow the single responbility principal and define each entity individually
2. follow the open/close principal and liskov principal as well
3. Ensure your code is clean, well-documented, and follows best practices.

class ValidateInput
class SavetoDB
class EmailNotification
