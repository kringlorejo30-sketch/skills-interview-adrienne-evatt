# What's Built & What To Do Next

## What's Already Done (Code + Copy)

| Deliverable | File | Status |
|---|---|---|
| WordPress landing page (PHP template) | `wp-content/themes/twentytwentyfive/page-workshop-landing.php` | ✅ Ready |
| Standalone HTML preview (open in browser now) | `workshop-landing.html` | ✅ Ready |
| wp-config.php for Spaceship | `wp-config.php` | ✅ Ready (fill in DB credentials) |
| Brand assets in theme | `wp-content/themes/twentytwentyfive/workshop-assets/` | ✅ Ready |
| All written copy (social, LinkedIn, audit, strategy) | `submission-content.md` | ✅ Ready |

---

## Step 1 — Preview the Landing Page Right Now

Open `workshop-landing.html` in your browser. Everything should display correctly — the checkout modal, FAQ accordion, mobile layout. Record your Loom here if needed.

---

## Step 2 — Set Up Spaceship Hosting

1. Log into Spaceship → **Hosting** → purchase/activate a hosting plan
2. In **cPanel** → **MySQL Databases**:
   - Create a database (e.g., `karlai_workshop`)
   - Create a user (e.g., `karlai_wp`) with a strong password
   - Add the user to the database with **All Privileges**
3. Open `wp-config.php` and fill in:
   ```php
   define( 'DB_NAME',     'karlai_workshop' );
   define( 'DB_USER',     'karlai_wp' );
   define( 'DB_PASSWORD', 'your-password-here' );
   ```
4. Visit https://api.wordpress.org/secret-key/1.1/salt/ and paste the generated keys into `wp-config.php`

---

## Step 3 — Upload Files to Spaceship via FTP

In cPanel → **FTP Accounts**, create an FTP account.

Using FileZilla (free):
- Host: your domain (e.g., ftp.yourdomain.com)
- Username + Password: from the FTP account you just created
- Port: 21

Upload the entire **Skills Interview** folder contents into the **public_html** directory on the server.

---

## Step 4 — Run the WordPress Installer

Visit your domain in a browser → WordPress will walk you through the 5-minute setup.
- Site Title: `Adrienne Evatt Coaching — Workshop`
- Create an admin username + password (save these!)

---

## Step 5 — Set Up the Landing Page

1. Log in to `yourdomain.com/wp-admin`
2. **Appearance → Themes** → Twenty Twenty-Five should already be active
3. **Pages → Add New**:
   - Title: `Workshop`
   - In the sidebar: **Page Attributes → Template → Workshop Landing Page**
   - Click **Publish**
4. **Settings → Reading**:
   - Your homepage displays: **A static page**
   - Homepage: **Workshop**
5. Visit your domain — the landing page should be live

**Your preview link will be:** `https://yourdomain.com` (or whatever domain you bought on Spaceship)

---

## Step 6 — Social Media (Canva — Do This Yourself)

The copy and visual direction for both graphics are in `submission-content.md` → Assignment 1.

Create in Canva:
- **Coaching carousel** (5 slides): Use the slide-by-slide copy. Instagram size (1080×1080). Colors: dark charcoal background + gold accent + white text. Import `adrienne-coaching.jpg` for slide 1.
- **Farm graphic** (1 post): Instagram/Facebook size. Dark olive green background. Import `farm-food.jpg`. Use the layout direction from the doc.

When done: click **Share → Copy link** in Canva for each. These are your "editable design links."

---

## Step 7 — Video Editing (Assignment 4)

If you have the raw video from the Google Drive:
1. Import into CapCut
2. Follow the reel structure in `submission-content.md` → Assignment 4
3. Export as MP4

---

## Step 8 — Organize Google Drive Submission Folder

Folder name: `Karlai Kring – Paid Skills Assessment`

Subfolders:
```
00 – Start Here       ← Master Google Doc with all links
01 – Social Media     ← Canva graphics + exported images + captions
02 – LinkedIn         ← Post + 3 improvement recommendations
03 – Website          ← Audit write-up + WordPress link + screenshots
04 – Video Editing    ← Finished MP4
05 – Strategic Recommendations ← Your Q1–Q4 answers
06 – Video Walkthrough ← Loom recording (max 5 min)
```

Paste all content from `submission-content.md` into the relevant Google Docs.

---

## Step 9 — Screen Recording (Loom, max 5 minutes)

Cover:
1. Show the live WordPress landing page (desktop + mobile view)
2. Click the checkout CTA → show the modal → submit → show thank-you
3. Show the WordPress editor with the page template assigned
4. Walk through 2–3 key decisions (why this headline, why this layout)

---

## Step 10 — Submit

Share the Google Drive folder with: `adrienne.evatt@gmail.com` (view access)

Send email to: `adrienne.evatt@gmail.com`
Subject: `Paid Skills Assessment – Karlai Kring`
Body: Link to the master submission Google Doc and the Google Drive folder

---

## Brief Completeness Audit

| Requirement | Status | Notes |
|---|---|---|
| Instagram carousel (4–5 slides) for coaching | ✅ | Copy + direction done; execute in Canva |
| Promotional graphic for Urban Dreamer Farm | ✅ | Copy + direction done; execute in Canva |
| Captions + CTAs for both | ✅ | In submission-content.md |
| LinkedIn post | ✅ | In submission-content.md |
| 3 LinkedIn improvements with explanation | ✅ | In submission-content.md |
| 5 website audit recommendations | ✅ | In submission-content.md |
| WordPress landing page | ✅ | PHP template + standalone HTML |
| Compelling headline | ✅ | "Stop Overworking. Start Overearning." |
| Workshop description | ✅ | Done |
| Customer benefits | ✅ | 6-card benefits grid |
| Professional visual layout | ✅ | Full responsive design |
| Clear purchase CTA | ✅ | Multiple throughout |
| Demo checkout | ✅ | Modal with form + thank-you state |
| Mobile-friendly | ✅ | Fully responsive |
| Stripe/PayPal connection explanation | ✅ | In submission-content.md |
| Video delivery explanation | ✅ | In submission-content.md |
| Email automation explanation | ✅ | In submission-content.md |
| Video editing (20–45 sec reel) | ⚠️ | Raw footage needed; approach documented |
| 3 priority projects | ✅ | In submission-content.md |
| Automation recommendations | ✅ | In submission-content.md |
| Revenue/marketing opportunities | ✅ | In submission-content.md |
| What I'd need from client | ✅ | In submission-content.md |
| Time log | ✅ | In submission-content.md |
| Tools/AI disclosure | ✅ | In submission-content.md |
| Canva editable links | ⚠️ | You need to build these in Canva |
| Screen recording walkthrough | ⚠️ | Record with Loom after Spaceship is live |
| Google Drive folder organized | ⚠️ | You need to create and populate this |
