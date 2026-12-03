# Solitary Studios website

The website for Solitary Studios, built with plain **HTML, CSS, JavaScript (jQuery) and PHP + MySQL**. No frameworks.

## How to run it (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this whole folder into `C:\xampp\htdocs\` and rename it to `solitary-studios`.
3. Open <http://localhost/phpmyadmin>, click **Import**, choose `database/solitary_studios.sql` and press **Go**.
4. Open the website: <http://localhost/solitary-studios/>
5. Open the admin panel: <http://localhost/solitary-studios/admin/>.
   The first time, it asks you to create an admin account.

If your MySQL user or password is not the XAMPP default (`root` with no password), change it in `config/database.php`.

### Uploading big trailer videos

PHP only accepts small uploads by default. To upload trailers from the admin panel, open `C:\xampp\php\php.ini`, set
`upload_max_filesize = 200M` and `post_max_size = 210M`, and restart Apache.

## Folder structure

```
index.php                 Home page
games.php                 All games
game.php                  One game (game.php?slug=goodnight)
contact.php               Contact form
shop.php                  Shop (coming soon)

ajax/
  send-message.php        Saves the contact form (called with AJAX)

includes/                 Pieces shared by every public page
  functions.php           Helper and database functions
  header.php              <head> and navigation
  footer.php              Footer and scripts
  game-card.php           One game card
  partners.php            "Our partners" logo strip

config/
  database.php            Database login details

database/
  solitary_studios.sql    Tables and starting data (import this once)

assets/
  css/style.css           Website styles
  js/main.js              Menu, header, video popup
  js/gallery.js           Screenshot popup on the game page
  js/contact.js           Contact form (AJAX)
  images/brand/           Logos and favicon
  images/partners/        Partner logos
  images/misc/            Extra artwork not used on the site yet
  videos/                 Home page trailer
  games/<game-name>/      cover, trailer.mp4, screenshots/, extras/

admin/                    Admin panel
  index.php               Dashboard
  games.php               List of games
  game-form.php           Add / edit a game
  messages.php            Contact form messages
  account.php             Change password
  login.php, logout.php, setup.php
  ajax/                   Delete game, delete screenshot, delete message, mark read
  includes/               Admin helpers, header and footer
  assets/                 Admin CSS and JavaScript

uploads/games/            Files uploaded from the admin panel
_old-version/             The old HTML pages and duplicate images (safe to delete)
```

## How the pages work

Every public page follows the same pattern:

```php
<?php
require_once 'includes/functions.php';   // 1. load helpers + database

$page_title = 'Games | Solitary Studios'; // 2. set page settings
$games = get_all_games();                 // 3. get the data

include 'includes/header.php';            // 4. print the page
?>
    ... page HTML ...
<?php include 'includes/footer.php'; ?>
```

The game pages are no longer separate HTML files: `game.php` reads the game from the database,
so a new game added in the admin panel gets its own page automatically.
