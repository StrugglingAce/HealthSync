# 🤖 AI Reflection — Health Sync Capstone

**Student:** Chibuzor Awanye 
**Project:** Health Sync  
**Program:** Mobile Web Development (MWDWC)  
**Tool Used:** Php & sql

---

## How I Used AI

I used Claude as a development assistant throughout this project — similar to how a developer might use documentation, Stack Overflow, or a senior developer to bounce ideas off. I did not use it to blindly generate and submit code. Every output was reviewed, tested, and debugged by me before it became part of the project.

**Specifically, AI helped with:**

- **Debugging** — When errors showed up (500s, path failures, MySQL warnings), I pasted the error message and got explanations of the root cause, not just a fix
- **Code review** — Asking things like "is this the right way to hash a password in PHP?" to verify my implementation
- **Explaining concepts** — Using AI to understand *why* something works, like why PRG (Post-Redirect-Get) prevents duplicate form submissions, or why `__DIR__` behaves differently from a relative path in Apache

---

## What I Verified and Understood

I made a point of not moving forward with code I couldn't explain. Like when I was trying to figure out why the site was already a day ahead and my instructor highlighted the timezone, i had ai look into it and verified its coding assistance by trying it until later

---

## Problems I Solved Using AI (and What I Learned)

### 1. `Failed to open stream` — Path Resolution
AI explained that `require_once 'includes/file.php'` is relative to Apache's working directory, not the file calling it. The fix — `__DIR__ . '/includes/file.php'` — is something I now use by default on every PHP project.

**What I learned:** PHP's include paths are not what they seem in a server context. `__DIR__` is always reliable.

---

### 2. UTC Date Bug — Dashboard Showing Tomorrow's Date
My instructor noticed the dashboard said "Sunday May 10" when it was Saturday May 9. she suspected timezone and AI confirmed it: XAMPP defaults PHP to UTC, and at 8pm EDT, UTC has already flipped to the next day.

**What I learned:** Server-side date functions depend entirely on the server's timezone setting. This is the kind of subtle bug that breaks  apps in real companies — I set `date_default_timezone_set()` and configure `php.ini`.

---

### 3. Forms Retaining Data After Save
After saving a daily log, navigating away and back still showed the old submitted values. AI introduced me to the PRG pattern — something not covered in my coursework — and I implemented it across all form pages.

**What I learned:** A redirect after POST is not just a UX nicety — it's a fundamental web pattern that prevents double-submission and dirty state.

---

## Honest Assessment

AI significantly accelerated the parts of development that are repetitive and structural — writing the same CRUD pattern six times across six pages, generating consistent CSS variables. Without it, those parts would have taken much longer.

The debugging sessions were the most valuable part. Being forced to understand *why* something was broken — not just copy a fix — made the difference between learning and just getting work done. Every bug in this project became something I can recognize and solve on my own in the future.

I would not have been able to present and explain this project if I hadn't understood the code. The several times I tried to move forward with something I didn't understand, it broke in a new way and I couldn't diagnose it — which pushed me back to actually learning it.

---

## What I Would Do Differently

- Set up `php.ini` timezone and error reporting at the start of the project, not halfway through
- Apply the PRG pattern from the first form I built instead of retrofitting it later
