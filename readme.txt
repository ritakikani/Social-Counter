=== Social Media Like Counter ===

Contributors: kikanirita
Requires at least: 5.8.0
Tested up to: 6.1.1
Stable tag: 1.0.0
License: GNU General Public License v3.0

Collect the Informatin from attendee based on the organizer selected fields.

Description:
------------
A simple and easy-to-use plugin to display social media like counts for your posts.
Supports platforms like Facebook, Instagram, and Twitter. Lightweight, fast, and customizable.

Features:
---------
- Displays like counts from popular social media platforms.
- Easy integration into websites or web apps.
- Customizable design and appearance.
- Real-time updates for like counts.

Installation:
-------------
1. Using NPM:
   npm install social-media-like-counter

2. Using CDN:
   Include the script in your HTML:
   <script src="https://cdn.example.com/social-media-like-counter.js"></script>

Usage:
------
1. JavaScript Example:
   const counter = new LikeCounter({
       platform: 'facebook',        // 'instagram', 'twitter', etc.
       postUrl: 'https://www.facebook.com/yourpost',
       container: '#like-counter'
   });
   counter.init();

2. HTML Example:
   <div id="like-counter"></div>
   <script src="social-media-like-counter.js"></script>
   <script>
       const counter = new LikeCounter({
           platform: 'instagram',
           postUrl: 'https://www.instagram.com/p/yourpost/',
           container: '#like-counter'
       });
       counter.init();
   </script>

Configuration Options:
----------------------
- platform: String, default 'facebook' — social media platform to fetch likes from.
- postUrl: String — URL of the post/page.
- container: String — HTML element selector to display the count.
- theme: String, default 'light' — 'light' or 'dark' theme.

Contribution:
-------------
Contributions are welcome! Please open issues or pull requests to improve the plugin.

License:
--------
MIT License

== Changelog ==

= 1.0.0 =

* First release.

