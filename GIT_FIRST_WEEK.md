# Git in your first week

Lesson 2 explains what these words mean. This page is the short version to keep open while you work. You need three actions: clone, commit and push, all in GitHub Desktop.

## Set up once

1. Create a GitHub account. Your username does not have to include your real name. Send the username to your instructor through D2L.
2. Install GitHub Desktop and sign in.
3. Create your own private repository named `techflow` by following Part 2 of the setup guide in D2L. If you are reading this in your repository, you have done that step.
4. In your repository on GitHub, select **Code**, then **Open with GitHub Desktop**.
5. For the local path, choose your XAMPP `htdocs` folder and name the folder `techflow`.
6. Open <http://localhost/techflow/index.php>. You should see the TechFlow page.

## Each time you work

1. Change a file and test it in the browser.
2. In GitHub Desktop, check the changed lines.
3. Write a summary that names one change, such as `Show current milestone on home page (#1)`.
4. Select **Commit to main**.
5. Select **Push origin**. Your work is now on GitHub.

## If something goes wrong

| What you see | What to do |
| --- | --- |
| The page says Not Found | Check that the folder in `htdocs` is named `techflow`. |
| Nothing appears under Changes | Save the file, and check that you edited the copy inside `htdocs/techflow`. |
| Push is rejected | Select **Fetch origin**, then **Pull origin**, then push again. |
| You committed a password | Change the password first. Then tell your instructor. Deleting the file does not remove it from the history. |
| You are stuck for more than 15 minutes | On GitHub, select **Add file**, then **Upload files**, and upload your work. It counts. Then ask for help. |
