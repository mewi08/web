# 🎬 Video Tracking Platform (PHP + JavaScript + MySQL)

## 📌 Description

Video Tracking Platform is a lightweight web application built with **PHP 8+, MySQL, and Vanilla JavaScript** that allows tracking student interaction with course videos.

The system stores viewing progress, completion percentage, and activity history.  
It is integrated with **Moodle via LTI 1.1**.

---

## 🚀 Features

### 🎓 Student Side

- HTML5 video player
- Real-time progress tracking
- Automatic saving of watched time
- Completion detection based on percentage (95% threshold)

### 👨‍💼 Admin Side

- Video upload (mp4, webm, ogg — max 500MB)
- Enable / Disable videos
- View tracking records per student
- Monitor:
  - Student name
  - Course ID
  - Video title
  - Percentage watched
  - Status (not started / in progress / completed)
  - Started at
  - Completed at
  - Last activity

---

## 🛠 Tech Stack

- PHP 8+
- MySQL
- Composer
- Vanilla JavaScript
- HTML5 Video API
- Bootstrap 5.3
- MVC Architecture (Controllers / Models / Views / Services)

---

## 📋 Requirements

- PHP >= 8.0
- MySQL >= 5.7
- Composer
- Apache or Nginx
- XAMPP (recommended for local development)

---

## 📂 Project Structure

```
web/
│
├── api/
│   ├── save_progress.php
│   ├── toggle_video.php
│   └── upload_video.php
│
├── app/
│   ├── controllers/
│   │   ├── AdminProgressController.php
│   │   ├── AdminStatsController.php
│   │   ├── AdminUploadController.php
│   │   ├── AdminVideosController.php
│   │   ├── LaunchController.php
│   │   ├── StudentController.php
│   │   ├── VideoController.php
│   │   └── VideoTrackingController.php
│   │
│   ├── database/
│   │   ├── Connection.php
│   │   └── db.sql
│   │
│   ├── models/
│   │   ├── UserModel.php
│   │   ├── VideoModel.php
│   │   └── VideoTrackingModel.php
│   │
│   └── services/
│       ├── LTIService.php
│       ├── VideoService.php
│       └── VideoTrackingService.php
│
├── public/
│   └── js/
│       ├── admin.js
│       ├── student.js
│       ├── toggle.js
│       ├── upload.js
│       └── progress.js
│
├── views/
│   ├── admin/
│   │   ├── progress.php
│   │   ├── stats.php
│   │   ├── upload.php
│   │   └── videos.php
│   │
│   └── student/
│       └── index.php
│
├── .env
├── .gitignore
├── .htaccess
├── composer.json
├── composer.lock
├── index.php
├── launcher.php
└── README.md
```

---

## ⚙️ Installation

### 1️⃣ Clone repository

```bash
git clone https://github.com/mewi08/web.git
cd web
```

### 2️⃣ Install dependencies

```bash
composer install
```

### 3️⃣ Configure environment

Create a `.env` file in the root of the project:

```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=your_database
DB_USER=your_user
DB_PASS=your_password

LTI_KEY=your_lti_key
LTI_SECRET=your_lti_secret
```

Do NOT edit credentials inside `Connection.php`.

### 4️⃣ Set up database

Import the SQL schema:

```bash
mysql -u your_user -p your_database < app/database/db.sql
```

### 5️⃣ Start local server

If using XAMPP:

- Place project inside `htdocs`
- Start Apache and MySQL
- Open:

```
http://localhost/web/
```

---

## 🔄 How Tracking Works

1. Student launches the app via Moodle (LTI)
2. Session is created with `user_id`, `course_id`, `name`, and `roles`
3. Student selects a video — it opens in a modal player
4. JavaScript listens to video events:
   - `timeupdate` (every 10 seconds)
   - `pause`
   - `ended`
   - `beforeunload` (uses `sendBeacon`)
5. A POST request is sent to:

```
/api/save_progress.php
```

6. PHP saves data into MySQL:
   - Watched seconds
   - Percentage
   - Status
   - Timestamps
7. Progress never decreases — completed videos stay completed

---

## 🌐 Moodle Integration (LTI 1.1)

### Configure in Moodle

1. Go to your course → **Add activity** → **External Tool**
2. Set the tool URL:

```
http://yourdomain.com/web/launcher.php
```

3. Set the **Consumer Key** and **Shared Secret** matching your `.env`:

```
LTI_KEY=your_lti_key
LTI_SECRET=your_lti_secret
```

4. Enable:
   - ✅ Share launcher's name with tool
   - ✅ Share launcher's email with tool

### Role Mapping

| Moodle Role | Redirect |
|---|---|
| Administrator | Admin panel (upload, videos, progress, stats) |
| Instructor | Admin panel |
| Student / Learner | Student video list |

---

## 📄 License

This project is open-source and free to use for educational purposes.