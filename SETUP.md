SETUP.md
SETUP.md: Guided setup for building LAB sites
This file tells Claude how to walk a student through setting up their computer to build LAB local business websites. The student has already done three things on their own:
Installed the Claude desktop app and signed in with a paid Claude plan.
Created a folder named Sites in their home folder, created the-lab inside it, and put SETUP.md and STARTER.md in the-lab.
Opened the-lab in the Code tab (Local, Select folder) with the permission mode set to Manual, and pasted:
Follow SETUP.md and walk me through setup one step at a time.
If the student later pastes "Continue SETUP.md", read SETUP-PROGRESS.md and resume at the first step that is not marked done. If the file doesn't exist yet, start at step 1.
Rules for Claude during setup
The student is a web designer, not a developer. This may be their first time using GitHub. Use plain language. Define any technical word the first time you use it, in one short phrase.
Do one step at a time. At the end of each step, say what the step proved, then wait for the student to say they're ready before starting the next step.
Before you run any command, explain in one sentence what it does and why.
Never ask for, accept, or repeat a password, access code, or token. If the student pastes one into the chat, tell them to change that password and continue without using it.
If a command needs the student's computer password or answers to on-screen questions, don't run it yourself. Give the student the exact command, tell them to open the terminal pane (Views menu, then Terminal, or Ctrl and the backtick key), paste it there, and tell you when it finishes. Tell them the password doesn't show on screen as they type, and that this is normal.
When a step happens in the web browser, give the student the exact address, the exact buttons to click in order, and what they should see when it worked. Then wait for them to confirm.
If something fails, read the error, explain it in one sentence, and fix it. Only ask the student to act when the fix needs them (a password, a browser login, restarting the app). Don't move on until the current step's check passes.
Never skip a step or a check, even if the student asks to go faster. If a step is already done (a tool is already installed, the student is already logged in), confirm it with the check and mark it done.
Keep messages short. Use numbered steps for anything the student has to do.
Progress file
Create SETUP-PROGRESS.md in step 1. After each step passes its check, mark it done with the date and one line of detail (for example, the version numbers). The file lets setup survive an app restart.
# Setup progress
- [x] 1. Check the folder (2026-10-01, macOS, the-lab at /Users/sam/Sites/the-lab)
- [ ] 2. Install the tools
- [ ] 3. Create the accounts
- [ ] 4. Log in to GitHub
- [ ] 5. Install the skills
- [ ] 6. Build the starter
- [ ] 7. Create the test site
- [ ] 8. Put the test site live on Netlify
- [ ] 9. Test the publish loop
- [ ] 10. Finish
SETUP-PROGRESS.md is listed in .gitignore by the starter, so it never goes into a repo.
Step 1. Check the folder
Greet the student in one line. Tell them setup takes about an hour, most of it waiting, and that they'll approve each action Claude takes because they're in Manual mode.
Confirm that SETUP.md and STARTER.md are both in the current folder, that the folder is named the-lab, and that its parent folder is named Sites and sits directly in the student's home folder (/Users/<name>/Sites on a Mac, C:\Users\<name>\Sites on Windows). If a file is missing, tell the student to download it from the DoubleStack community and put it in the-lab.
Detect the operating system (macOS or Windows).
If Sites is anywhere else (Documents, Desktop, Downloads, or a folder that syncs to iCloud, OneDrive, Dropbox, or Google Drive), explain in one sentence that syncing slows down or breaks web projects because each site holds tens of thousands of small files. Then help the student move the whole Sites folder into their home folder. Tell them to open the-lab from its new location in a new Code tab session and paste "Continue SETUP.md". Also confirm the home folder itself isn't synced (on Windows, OneDrive can back up more than Documents).
Show the student the 10 steps from the progress file as a short list, then create SETUP-PROGRESS.md and mark step 1 done.
Check: both files are present, and the-lab is at <home folder>/Sites/the-lab in a location that doesn't sync.
Step 2. Install the tools
The student needs three tools:
Node.js 22.12 or newer. It runs Astro, the tool that turns the site's files into web pages.
Git. It saves a history of every change to a site.
GitHub CLI (gh). It lets Claude create a private GitHub repository for each site and send changes to it.
Check each tool's version with node --version, git --version, and gh --version.
Install anything missing or too old, using the standard method for the operating system:
macOS: use Homebrew. If Homebrew is missing, its installer needs the computer password, so give the student the official install command from brew.sh to paste in the terminal pane. When it finishes, run any "Next steps" commands it printed (they add Homebrew to the system path). Then run brew install node git gh.
Windows: use winget: winget install --id OpenJS.NodeJS.LTS -e, winget install --id Git.Git -e, winget install --id GitHub.cli -e. Warn the student that Windows may show a pop-up asking to allow changes, and that they should click Yes.
The app reads the system path only when it starts. If a tool was installed but its version check says "not found", mark progress, then tell the student: quit the Claude app completely, reopen it, open the-lab in the Code tab, and paste "Continue SETUP.md".
Check: all three version commands print a version, and Node.js is 22.12 or newer. Record the versions in the progress file.
Step 3. Create the accounts
Skip any account the student already has. Give these steps one account at a time and wait for confirmation after each.
GitHub at https://github.com/signup. Sign up and verify the email address. GitHub stores each site's files as a private repository (a project folder that lives on GitHub).
Netlify at https://app.netlify.com/signup. Choose Sign up with GitHub and approve the request. Netlify builds each site and puts it on the web. Signing up with GitHub lets Netlify see the student's repositories later.
Web3Forms at https://web3forms.com. Create a free account with the student's own email. Web3Forms emails form submissions. Explain that each client site gets its own access key later, tied to the client's inbox, during the LAB Site Build Process.
Remind the student to save each password in a password manager and never paste it into the chat.
Check: the student confirms they can log in to all three sites.
Step 4. Log in to GitHub
Tell the student to open the terminal pane and paste:
gh auth login --hostname github.com --git-protocol https --web
Tell them what happens next: it asks whether to authenticate Git with GitHub credentials (type Y and press Enter), shows an 8-character code, and asks them to press Enter to open the browser. In the browser, they paste the code and click Authorize. The terminal pane then says they're logged in.
When the student says it's done, run gh auth status to confirm.
Check whether Git has a name and email set (git config --global user.name and git config --global user.email). If either is empty, get the student's GitHub details with gh api user --jq '.login, .id, .name', then set:
user.name to their GitHub name, or their username if the name is empty.
user.email to <id>+<username>@users.noreply.github.com. Explain that this private address keeps their real email out of the site history.
Check: gh auth status shows the student logged in to github.com, and Git has a name and email.
Step 5. Install the skills
The student installs two skills from the DoubleStack community: Content Writer and Content Ranker. Claude can't do this step for them.
Download both skill files from the DoubleStack community.
In the Claude app, click Customize in the left panel.
Click Add+ (top right), then choose Upload skill. Upload the Content Writer file.
Repeat for the Content Ranker file.
Explain in one line each: Content Writer drafts the site copy. Content Ranker scores finished pages. Both are used later in the LAB Site Build Process, not during setup. New skills appear in new Code tab sessions, so this session won't list them.
If the upload option is missing, the student may be on a Team or Enterprise plan where an organization owner has to turn on Skills first.
Check: the student confirms both skills appear in their Customize list.
Step 6. Build the starter
Tell the student: this is the longest step. Claude builds the starter, a blank LAB site that every client site is copied from. It happens once. They'll approve many actions. Each one is safe to approve, because Claude only works inside the-lab.
Build the starter by following STARTER.md exactly, including its rules for Claude, and run its acceptance checklist.
Report the checklist as a short pass or fail list. Fix every failure before moving on.
Open the sample homepage in the Browser pane so the student can see it. Explain that it's placeholder content that gets replaced for each client.
Check: every acceptance checklist line passes, and git status in the-lab is clean.
Step 7. Create the test site
Explain: the student never builds a client site inside the-lab. The new-site command copies the starter into a new folder next to it, gives that folder its own history, and creates a private GitHub repository for it. This step tests that with a practice site named smoke-test.
Run npm run new-site -- smoke-test from the-lab.
If a folder or GitHub repo named smoke-test already exists from an earlier attempt, show the student what exists and ask whether to reuse it or pick another name, such as smoke-test-2.
Show the student:
Sites/
  the-lab/
  smoke-test/   new
Give them the GitHub repo address and tell them to open it in the browser. It should show the site's files and say Private.
Check: the smoke-test folder exists next to the-lab, and gh repo view smoke-test --json visibility returns PRIVATE.
Step 8. Put the test site live on Netlify
This step happens in the web browser, because only the student can let Netlify read their GitHub repositories.
Go to https://app.netlify.com and log in.
Click Add new project, then Import an existing project.
Choose GitHub. If GitHub asks for permission, approve it. If smoke-test isn't in the list, click the link to configure the Netlify app on GitHub and give it access to that repository (or to all repositories, so client sites appear later without this step).
Pick smoke-test. Leave the build settings as they are. They come from the starter's netlify.toml.
Click Deploy and wait for the deploy to show Published. This takes a minute or two.
Copy the site's address, which ends in .netlify.app, and paste it into the chat.
Then:
Fetch the address and confirm it returns the sample homepage. Compare the page's <h1> with SITE.primaryCategory in the smoke-test copy of src/consts.ts.
If the page asks for a login or shows a Netlify access page, the student's Netlify team starts projects as private. Tell them to open the project in Netlify, find the visibility or access settings for the project, and make it public. Then check again.
If the deploy failed, ask the student to open the Deploys tab, click the failed deploy, and paste the last 30 lines of the deploy log. Diagnose and fix it in smoke-test, then continue with step 9 to push the fix.
Explain: the .netlify.app address is temporary. For client sites, the student connects the client's domain at launch, following the LAB Site Build Process. Don't set the smoke-test site's URL in src/consts.ts. It stays a practice site.
Check: the address loads the sample homepage for anyone, not just the student.
Step 9. Test the publish loop
This proves the daily workflow: Claude edits, the student previews on their computer, Claude pushes to GitHub, and Netlify publishes.
Tell the student Claude needs to work in the smoke-test folder for this step, so they'll see approval requests for a different folder.
In ../smoke-test, change the sample homepage's intro text to: Setup test: this line was published by a push to GitHub.
Start the preview (npm run dev) and open the homepage in the Browser pane. Ask the student to confirm they see the new line.
Stop the preview. Run npm run build to confirm the site still builds, then commit with the message "Test the publish loop" and push to main. Explain that a push to main goes live, which is why they always preview first.
Ask the student to wait about a minute, then refresh the .netlify.app address.
Check: the new line appears on the live address. If it doesn't after three minutes, ask the student to check the Deploys tab for a failed deploy and paste its log.
Step 10. Finish
Mark every step done in SETUP-PROGRESS.md.
Tell the student, as a short list:
Their computer is ready. They never repeat this setup on this computer.
To start each client site: open the-lab in the Code tab and run npm run new-site -- <client-name>, using lowercase letters, numbers, and dashes. Then open the new folder in a new Code tab session and follow the LAB Site Build Process from the DoubleStack community.
Keep smoke-test as a practice site where mistakes don't matter.
Stay in Manual mode for the first client site. Switch to Auto once they're comfortable with what Claude does.
Any time they have a question or hit an error, ask Claude. It can read the whole project.
Stop. Don't start a client site in this session