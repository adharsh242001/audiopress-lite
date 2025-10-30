# AudioPress Lite - Installation & Setup Guide

## 📦 Quick Installation

### Option 1: WordPress Admin Upload (Easiest)

1. **Zip the plugin folder**
   - Compress the entire `audiopress-lite` folder into `audiopress-lite.zip`

2. **Upload to WordPress**
   - Go to your WordPress admin: `Plugins > Add New > Upload Plugin`
   - Click "Choose File" and select `audiopress-lite.zip`
   - Click "Install Now"
   - Click "Activate Plugin"

3. **Done!** 🎉

### Option 2: FTP/File Manager Upload

1. **Upload via FTP**
   - Connect to your server via FTP (FileZilla, etc.)
   - Navigate to `/wp-content/plugins/`
   - Upload the entire `audiopress-lite` folder

2. **Activate**
   - Go to WordPress admin: `Plugins`
   - Find "AudioPress Lite" and click "Activate"

### Option 3: Server Command Line

```bash
# Navigate to WordPress plugins directory
cd /path/to/wordpress/wp-content/plugins/

# Upload or create the audiopress-lite folder here

# Set proper permissions
chmod -R 755 audiopress-lite/
chown -R www-data:www-data audiopress-lite/
```

Then activate via WordPress admin.

---

## ⚙️ Configuration

### Step 1: Access Settings

1. Go to WordPress admin
2. Navigate to: **Settings > AudioPress**

### Step 2: Configure Options

**Auto-Generate Audio**
- ✅ Check to automatically generate audio when publishing posts
- ⬜ Uncheck to only generate manually

**Player Position**
- **Above Content** - Player appears before article text
- **Below Content** - Player appears after article text  
- **Manual** - Use `[audiopress]` shortcode to place player anywhere

**Enable Schema Markup**
- ✅ Check to add SEO-friendly AudioObject schema
- Helps search engines understand your audio content

**Max Content Length**
- Set maximum characters to convert (default: 5000)
- Longer articles are truncated to this length

### Step 3: Save Settings

Click **"Save Changes"**

---

## 🎯 Usage Guide

### Method 1: Automatic Generation (Recommended)

**Setup once, works forever!**

1. Enable "Auto-Generate Audio" in settings
2. Write and publish any post
3. Audio player appears automatically ✨

### Method 2: Manual Generation

**For specific posts or testing:**

1. Edit any post in WordPress
2. Look for **"AudioPress - Audio Version"** box in the right sidebar
3. Click **"Generate Audio Version"** button
4. Wait for confirmation message
5. Publish or update the post

**Features:**
- ✅ Status indicator (Audio Ready / No Audio)
- 🔄 Generate button
- 👁️ Preview button (after generation)

### Method 3: Shortcode Placement

**For custom placement:**

Place this anywhere in your post content:

```
[audiopress]
```

**Examples:**

```html
<!-- At the top of content -->
[audiopress]
Your article content here...

<!-- Between paragraphs -->
First paragraph...
[audiopress]
Second paragraph...

<!-- At the end -->
Your article content...
[audiopress]
```

### Method 4: Theme Integration

**For developers - add to theme files:**

```php
<?php
// In your theme's single.php or content.php
if (function_exists('audiopress_get_audio_text')) {
    echo do_shortcode('[audiopress]');
}
?>
```

---

## 🎨 How It Looks

### The Audio Player

Users will see a beautiful, gradient-styled audio player with:

- 🔊 Play/Pause button
- ⏸️ Progress bar (clickable to seek)
- ⏱️ Time display (current / duration)
- 🔇 Mute/Unmute button
- 📊 Real-time status messages

### Colors

- Purple gradient background (#667eea to #764ba2)
- White controls for high contrast
- Responsive design for all devices

---

## 🐛 Troubleshooting

### Audio Not Generating

**Check:**
1. Is Puter.js loading? (Check browser console)
2. Is the post published? (Drafts don't auto-generate)
3. Is "Auto-Generate" enabled in settings?
4. Does the post have content?

### Player Not Appearing

**Check:**
1. Is this a single post page? (Not homepage/archive)
2. Is player position set correctly in settings?
3. Is there audio generated for this post?

### Preview Not Working in Admin

**Check:**
1. Generate audio first using the "Generate Audio Version" button
2. Refresh the page
3. Check browser console for JavaScript errors

### Styling Issues

**Solutions:**
1. Your theme might have conflicting styles
2. Add custom CSS in Appearance > Customize > Additional CSS
3. Use browser inspector to identify conflicting rules

---

## 🎓 Best Practices

### Content Optimization

1. **Keep titles clear** - They're read first in audio
2. **Use proper punctuation** - Helps TTS pacing
3. **Avoid complex HTML** - Stripped before conversion
4. **Set reasonable max length** - 3000-5000 chars optimal

### Performance

1. **Enable caching** - Plugin works with any caching
2. **Use CDN** - For faster page loads
3. **Don't worry about server load** - Audio generates client-side!

### SEO Optimization

1. **Keep Schema enabled** - Helps search engines
2. **Write good meta descriptions** - Used in schema
3. **Use featured images** - Included in AudioObject schema

---

## 📝 File Structure Reference

```
audiopress-lite/
├── audiopress-lite.php          # Main plugin file
├── readme.txt                    # WordPress.org readme
├── includes/
│   ├── admin-settings.php       # Settings page
│   ├── audio-generator.php      # Text preparation & AJAX
│   ├── audio-player.php         # Player display & shortcode
│   └── schema-generator.php     # SEO schema markup
└── assets/
    ├── css/
    │   ├── style.css            # Frontend player styles
    │   └── admin-style.css      # Admin styles
    └── js/
        ├── player.js            # Puter.js TTS integration
        └── admin-script.js      # Admin functionality
```

---

## 🔐 Permissions & Security

### Required Permissions

- **User Role:** Editor or Administrator
- **Capabilities:** `edit_posts`, `manage_options`

### Security Features

- ✅ Nonce verification on all AJAX calls
- ✅ Capability checks before processing
- ✅ Input sanitization and validation
- ✅ Output escaping for all displayed data
- ✅ No external API keys stored

---

## 🚀 What's Next?

### Future Features

- 📻 Multiple voice options
- 🌍 Language detection & selection
- 📊 Play count analytics
- 🎙️ Custom post type support
- 💾 Audio file caching option
- 🎨 Player theme customization UI

---

## 💬 Support & Feedback

- **Issues:** Open on GitHub
- **Questions:** WordPress.org support forum
- **Feature Requests:** GitHub discussions

---

## 📄 License

GPL v2 or later - Free to use, modify, and distribute!

---

**Enjoy AudioPress Lite! 🎉**

Make your content accessible and engaging with AI-powered audio narration.
