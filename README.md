# ResTrak

ResTrak is a full-stack web application built to help users create and manage resumes, browse and submit job listings, and track job applications through a central dashboard and workflow tools.

## Features

* **Central Hub (`shell.php`)**: Provides navigation across the platform and a centered three-card overview (**Resume**, **Job Board**, and **Tracker**) with direct **Go** actions.
* **User Authentication & Accounts**: Supports signing up, logging in, and logging out via dedicated HTML views and PHP session/database handlers.
* **Resume Builder & Viewing**: Allows users to build, save, and view resumes using client-side interactivity and backend persistence.
* **Job Board & Listings Management**: Displays job listings, supports submitting new listings, and provides editing, approval, and administrative listing actions.
* **Application Tracker**: Tracks application status and workflow progression on the frontend (`tracker.js` / `tracker.html`) alongside backend persistence (`tracker.php`).

## Project Structure

```text
rjw/
├── assets/
├── css/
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
│   ├── update-job.php
│   └── view_resumes.php
└── README.md