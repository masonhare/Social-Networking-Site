<div align="center">
  <h1>Social Networking Site</h1>
  <p><strong>Share posts, follow people, and explore activity across the network.</strong></p>
  <p>A PHP and MySQL web app built for COMP 440.</p>
  <p>
    <img src="https://img.shields.io/badge/backend-PHP%208.2%2B-777BB4?logo=php&amp;logoColor=white" alt="Backend: PHP 8.2 or newer">
    <img src="https://img.shields.io/badge/database-MySQL%208-4479A1?logo=mysql&amp;logoColor=white" alt="Database: MySQL 8">
    <img src="https://img.shields.io/badge/frontend-JavaScript-F7DF1E?logo=javascript&amp;logoColor=black" alt="Frontend: JavaScript">
  </p>
  <p>
    <a href="#features">Features</a> ·
    <a href="#analytics">Analytics</a> ·
    <a href="#quick-start">Quick start</a> ·
    <a href="#demo-data">Demo data</a>
  </p>
</div>

<p align="center">
  <img src="docs/screenshots/home-feed.png" alt="Social Networking Site home page showing the blog composer and a populated feed">
</p>
<p align="center"><em>Local demo with fictional members, a populated feed, and real results from MySQL.</em></p>

## Introduction

Social Networking Site is a blogging platform where users can publish tagged posts, comment on other people's posts, and follow profiles. The home page combines the feed with SQL reports on posting activity, shared follows, and comment sentiment.

## Quick start

On 64-bit Windows, run this from the project folder in PowerShell.

```powershell
.\start.ps1
```

The launcher obtains portable PHP and MySQL packages on first run, starts both services on localhost, imports the schema, and loads the full demo dataset before the website starts. After verifying that the demo account can sign in, it opens the login page in your default browser. Sign in as `demo_maya` with password `SocialDemo2026!`. Press **Ctrl+C** in the terminal to stop the servers. Pass `-NoBrowser` to start the site without opening a tab.

If the automatic downloads are unavailable, place the [PHP ZIP](https://downloads.php.net/~windows/releases/archives/php-8.4.27-nts-Win32-vs17-x64.zip) and [MySQL ZIP](https://dev.mysql.com/get/Downloads/MySQL-8.4/mysql-8.4.13.1-winx64.zip) in **Downloads** or point the launcher to their directory with `-ArchiveDirectory`. The launcher picks a free port if a default is busy. Use `-WebPort` or `-DatabasePort` to require a specific port.

## Features

### Sign up and sign in

Create an account with a username, name, email address, and phone number. Registration checks the password confirmation and enforces unique usernames, email addresses, and phone numbers. The app hashes passwords and briefly throttles repeated failed sign-in attempts. The home page has a logout button.

![Sign-up and sign-in forms filled with fictional account details](docs/screenshots/sign-up-and-login.png)

[View a successful registration](docs/screenshots/account-created.png)

### Browse, publish, and filter posts

The feed lists the newest posts first with the author, timestamp, and tags. Publish a post by entering a subject, description, and comma-separated tags. The app normalizes tags and limits each user to two posts per day. Search for a single tag to filter the feed, or submit an empty search to return to all posts.

| Compose a tagged post | Filter the populated feed |
| --- | --- |
| [![A draft of Book swap on Friday with its description and tags](docs/screenshots/new-post.png)](docs/screenshots/new-post.png) | [![Feed filtered to posts tagged campus](docs/screenshots/tag-search.png)](docs/screenshots/tag-search.png) |

[View the published post in the feed](docs/screenshots/post-published.png)
· [View an unmatched tag search](docs/screenshots/tag-no-results.png)

### Read and add comments

Expand a post's comments to see who wrote them, when they were posted, and whether the commenter selected positive or negative sentiment. Users can comment on someone else's post once and can submit up to three comments per day.

![Saturday garden cleanup with expanded positive and negative comments and a comment form](docs/screenshots/comments.png)

[View a newly submitted comment in the thread](docs/screenshots/comment-added.png)

### View and follow profiles

Open a profile from an author's or commenter's username. Profiles show follower and following counts. Use **Follow** or **Unfollow** on another user's profile. Your own profile also shows your registered name, email, phone number, and membership date.

| Your profile | Following a member | Member available to follow |
| --- | --- | --- |
| ![Demo Maya's profile with fictional contact details](docs/screenshots/own-profile.png) | ![Demo Jordan's profile with follower counts and the Unfollow button](docs/screenshots/member-profile.png) | ![Demo Jordan's profile with an updated follower count and the Follow button](docs/screenshots/follow-profile.png) |

## Analytics

Select **View Analytics** on the home page to open the reports.

| Report | What it shows | Try with the demo data | Screenshot |
| --- | --- | --- | --- |
| Same-day posts with two tags | Users who wrote two distinct posts on the same day, one matching each tag | `study` and `food` return `demo_maya` | [View result](docs/screenshots/analytics-dual-tag.png) |
| Most posts on a date | The authors with the highest post count on a selected date, including ties | November 30, 2026 returns `demo_maya` with 2 posts. December 1, 2026 returns a three-way tie. | [Top author](docs/screenshots/analytics-most-posts.png) · [Tied authors](docs/screenshots/analytics-tied-authors.png) |
| Shared follows | Accounts that both selected users follow | `demo_maya` and `demo_nina` both follow `demo_jordan` and `demo_riley` | [View result](docs/screenshots/analytics-shared-follows.png) |
| Users who never posted | Registered accounts with zero blog posts | `demo_avery`, `demo_casey`, and `demo_leo` | [View result](docs/screenshots/analytics-never-posted.png) |
| Posts with all-positive comments | A selected author's posts with at least one comment and only positive comments | `demo_maya` returns **Library study group** and **Study planners that fit on one page** | [View result](docs/screenshots/analytics-positive-posts.png) |
| Users who only left negative comments | Users who have commented and marked every comment negative | `demo_leo` | [View result](docs/screenshots/analytics-negative-commenters.png) |
| Authors whose posts received no negative comments | Authors with at least one post and no negative comments on any of their posts | `demo_maya`, `demo_nina`, `demo_quinn`, and `demo_taylor` | [View result](docs/screenshots/analytics-no-negative-comments.png) |

![The analytics section showing a populated report for the demo dataset](docs/screenshots/analytics-positive-posts.png)

## Local setup

For manual setup, install PHP 8.2 or newer with the `mysqli` and `mbstring` extensions and start a MySQL 8.4 server. Run these commands from the project root.

1. Import [`schema.sql`](schema.sql) into a fresh local database using an account with permission to create the database, tables, indexes, and triggers.

   ```text
   mysql -u root -p
   mysql> SOURCE schema.sql
   mysql> EXIT
   ```

2. Configure the local connection in [`db_connect.php`](db_connect.php). The schema creates the `Comp440SocialNetworkWebsite` database.
3. Start the PHP development server.

   ```sh
   php -S 127.0.0.1:8000
   ```

4. Open [the sign-in page](http://127.0.0.1:8000/views/login.php).

## Demo data

The launcher loads this fictional dataset automatically. It adds new sample records when the dataset is updated and preserves records already in the local database.

| Database table | Seeded rows | What the data demonstrates |
| --- | ---: | --- |
| `Users` | 12 | Complete profiles, active authors, readers who have never posted, and commenters with different activity patterns |
| `Blogs` | 22 | Posts across multiple dates, posting ties, active conversations, and posts waiting for their first comment |
| `Tags` | 20 | Shared topics and narrower tags to demonstrate broad, specific, and unmatched searches |
| `BlogTags` | 62 | Posts with several tags and topics that connect posts by different authors |
| `Comments` | 40 | Positive-only threads, mixed feedback, and an account that has posted exclusively negative comments |
| `Followers` | 37 | Follower counts, overlapping follows, and both follow-button states |

With manual setup, run this after importing the schema and configuring the database connection.

```sh
php docs/demo-data.php --local-demo
```

Sign in as `demo_maya` with the demo password `SocialDemo2026!`. Search for `study` to find **Library study group**, then expand its comments. Open **Saturday garden cleanup** to see both comment sentiments, or click `demo_jordan` to view a profile with followers and an **Unfollow** button. Use the analytics examples above to reproduce populated reports.

## Project structure

| Path | Purpose |
| --- | --- |
| [`controllers/`](controllers/) | Authentication, posts, user actions, analytics, and page routing |
| [`views/`](views/) | Sign-in, feed, and profile pages |
| [`public/`](public/) | Browser scripts for comment toggles and form validation |
| [`schema.sql`](schema.sql) | MySQL tables, indexes, and triggers |
| [`db_connect.php`](db_connect.php) | Database connection configuration |
| [`start.ps1`](start.ps1) | One-command Windows launcher |
| [`docs/demo-data.php`](docs/demo-data.php) | Fictional dataset for the local demo |
