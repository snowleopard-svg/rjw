# ResTrak

ResTrak is a full-stack web application built to help users create and manage resumes, browse and submit job listings, and track job applications through a central dashboard and workflow tools.

## Features
| Feature | Description | Key Files |
| --- | --- | --- |
| **Central Hub** | Provides navigation across the platform and a central dashboard entry point into the core tools. | `php/shell.php`, `css/layout.css`, `css/variables.css` |
| **Authentication & Accounts** | Handles user sign-up, login, session state, logout, and auth page styling. | `html/login.html`, `html/signup.html`, `php/login.php`, `php/signup.php`, `php/logout.php`, `php/config.inc.php`, `php/db.php`, `php/functions.inc.php`, `css/auth.css`, `sql/users.sql` |
| **Resume Builder & Viewer** | Lets users build, save, and view resumes with client-side interactivity and database-backed saving. | `html/resume.html`, `javaScript/resume.js`, `php/save_resumes.php`, `php/view_resumes.php`, `css/resume.css`, `sql/resume_builder.sql` |
| **Job Board & Admin Moderation** | Displays job listings, supports submitting and updating listings, and provides approval and administrative actions. | `php/jobboard.php`, `php/jobs.php`, `php/jobs.json`, `javaScript/jobboard.js`, `php/create-new-listing.php`, `php/submit-new-listing.php`, `php/edit-listings.php`, `php/update-job.php`, `php/approve.php`, `php/admin.php`, `php/admin-actions.php`, `sql/joblistings.sql` |
| **Application Tracker** | Tracks application statuses across workflow stages with separate saved data for each user, `401` guest preview handling, and automatic starter-card seeding for new empty accounts. | `html/tracker.html`, `javaScript/tracker.js`, `php/tracker.php`, `php/tracker.json`, `css/tracker.css`, `sql/tracker.sql` |

## Project Structure

rjw/
├── assets/
├── css/
│   ├── auth.css
│   ├── layout.css
│   ├── resume.css
│   ├── tracker.css
│   ├── variables.css
│   ├── whateverstyle.ccs
│   └── whateverstyle.css
├── html/
│   ├── login.html
│   ├── resume.html
│   ├── signup.html
│   └── tracker.html
├── javaScript/
│   ├── jobboard.js
│   ├── resume.js
│   └── tracker.js
├── php/
│   ├── admin-actions.php
│   ├── admin.php
│   ├── approve.php
│   ├── config.inc.php
│   ├── create-new-listing.php
│   ├── db.php
│   ├── edit-listings.php
│   ├── functions.inc.php
│   ├── jobboard.php
│   ├── jobs.json
│   ├── jobs.php
│   ├── login.php
│   ├── logout.php
│   ├── save_resumes.php
│   ├── shell.php
│   ├── signup.php
│   ├── submit-new-listing.php
│   ├── tracker.php
│   ├── tracker.json
│   ├── update-job.php
│   └── view_resumes.php
├── sql/
│   ├── joblistings.sql
│   ├── resume_builder.sql
│   ├── tracker.sql
│   └── users.sql
└── README.md