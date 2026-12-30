# UDAAN AWARDS 2026

A sleek, live-event awards reveal web application built with PHP, MySQL, and modern front-end technologies. Features a **Blur Mystery Horizontal Photo Reel**, an offline **Web Audio API sound engine** (metallic ticks, launch whoosh, brass bell ding & celebration chime), a cinematic **Winner Spotlight** modal with custom song playback & download, configurable **Company / Brand Settings**, and a dark-gold **Award Manager** admin panel.

---

## Screenshots

### Live Stage — Horizontal Photo Reel (Mystery Blur Mode)
![Stage Reel](docs/screenshots/stage-reel.png)

### Award Manager — Admin Panel
![Award Manager](docs/screenshots/admin-panel.png)

---

## Key Features

### Live Event Stage (`index.php`)
- **Horizontal Photo Reel**: CS:GO / Apple-style scrolling portrait cards gliding through a fixed center spotlight frame with pulsing top/bottom gold indicator needles and smooth edge fade masks.
- **Blur Mystery Mode**: All nominee photos and names remain stylishly blurred with a lock overlay while idle and scrolling — **only the winning card** sharply unblurs into crystal-clear focus upon lock-in.
- **Dramatic Pacing**: Single ~7.2s ease-out pass with a subtle near-miss tease, golden lock-in pulse, neighbor dimming, and a brief stage pause before opening the spotlight modal.
- **Web Audio API Sound Engine** (works offline, with MP3 fallback):
  - Speed-reactive metallic tick synced to every card crossing the center needle.
  - Airy launch whoosh on reel start.
  - Resonant brass **bell ding** + ascending celebration chime on winner lock-in.
  - Soft sparkle chime when clicking **Reveal Award**.
- **Winner Spotlight Modal**:
  - Blurred ambient backdrop behind portrait photos/videos (`object-fit: contain` — no cropping).
  - Manual **Play / Pause Winner Song** button with animated equalizer bars.
  - Side-by-side **Download** button for the winner's song.
  - Dramatic **Reveal Award** animation showing award title, citation, and a secondary confetti burst.
- **Hall of Fame Drawer**: Slide-over glass panel tracking awarded & remaining nominees via `localStorage`, ranked winner cards (click any winner to replay their spotlight), and a custom reset confirmation modal.
- **Evolved "Udaan" Gala Theme**: Deep obsidian & champagne-gold lighting with upward stage beams and gently rising gold sparks (respects `prefers-reduced-motion`).

### Award Manager (`admin.php`)
- Cohesive dark-gold dashboard matching the live stage.
- **Brand & Event Settings**: Click **Settings** in the header to set your **Company / Brand Name**, **Event Name**, and upload or remove a custom **Brand Logo** — updates automatically across the entire project (saved in `settings.json`).
- **KPI Summary Strip**: Total Nominees, With Video, With Song, and Missing Song.
- **Add & Edit Nominees**: Sticky Add panel with custom styled file pickers and live image preview; Edit modal showing current photo preview and attached media links.
- **Inline Song Player & Download**: Play/pause preview button and forced-download button (`?download_song=<id>`) right in the Actions column and inside the Edit modal.
- **Search & Filter**: Instant client-side search (name, award, description) and filter pills (`All`, `Has Video`, `Has Song`, `Missing Song`).
- **Safe File Handling**: Automatic cleanup of old photos, videos, and songs on update or delete, plus auto-dismissing toast alerts for `?status=added|updated|deleted`.

---

## Keyboard Shortcuts (Stage View)

| Key | Action |
|-----|--------|
| `Space` | Roll & Reveal next winner |
| `H` | Toggle Hall of Fame drawer |
| `M` | Mute / unmute all sounds |
| `F` | Toggle fullscreen mode |
| `Esc` | Close modal or drawer |

---

## Tech Stack

- **Backend**: PHP (MySQLi)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, Bootstrap 4.6, jQuery 3.5, Font Awesome 5
- **Typography**: `Playfair Display` & `Poppins` (Google Fonts)
- **Audio & Effects**: Web Audio API, `canvas-confetti`

---

## Project Structure

```text
awards/
├── index.php                  # Live Event Stage (Horizontal Photo Reel)
├── admin.php                  # Award Manager (CRUD, Play/Download Song)
├── config.php                 # .env loader & MySQLi connection
├── .env.example               # Environment variable template
├── .htaccess                  # Blocks direct web access to dotfiles (.env)
├── docs/
│   └── screenshots/           # README preview screenshots
├── images/                    # Nominee photos & app logo (uploads git-ignored)
├── songs/                     # Winner songs (uploads git-ignored)
├── videos/                    # Optional winner videos (uploads git-ignored)
└── sounds/
    ├── tick.mp3               # Fallback tick sound
    └── win.mp3                # Fallback win sound
```

---

## Local Setup (XAMPP)

### 1. Clone the repository
```bash
git clone <your-repo-url> C:\xampp\htdocs\awards
cd C:\xampp\htdocs\awards
```

### 2. Configure environment variables
Copy `.env.example` to `.env` and fill in your MySQL credentials:
```bash
cp .env.example .env
```

```env
DB_HOST=localhost
DB_USERNAME=root
DB_PASSWORD=
DB_NAME=awards_db
```

### 3. Create the database table
Start **Apache** and **MySQL** in XAMPP, create your database (matching `DB_NAME` in `.env`), and run:

```sql
CREATE TABLE `employee_awards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `award_title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `song_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4. Open in browser
- **Live Stage**: `http://localhost/awards/`
- **Award Manager**: `http://localhost/awards/admin.php`

> **Tip:** Make sure `upload_max_filesize` and `post_max_size` in `php.ini` are high enough (e.g., `64M`) if you plan to upload large MP3 songs or MP4 videos.

---

## Security & Git Hygiene

- `.env` is ignored by Git (`.gitignore`) and blocked from direct web access via `.htaccess`.
- Uploaded employee media in `images/`, `songs/`, and `videos/` is excluded from Git while preserving folder structure via `.gitkeep`.
- Only `images/logo_transparent.png` and `docs/screenshots/*.png` are tracked for branding and documentation.

---

## License

Internal event application — **Udaan Awards**.


![Live Stage — Horizontal Photo Reel](example_images\image-1.png)

![Award Manager — Admin Panel](example_images\image.png)

![Award - Revel](example_images\image-3.png)

![Add Nominee](C:\xampp\htdocs\awards\example_images\image-2.png)
