# FOB Google Reviews Plugin

A professional Google Reviews widget for Botble CMS that displays Google Business reviews with a beautiful carousel interface. Designed to match the professional design from eapps.com.

## Features

- ✨ **Beautiful Design**: Professional widget matching modern Google Reviews design
- 🎠 **Responsive Carousel**: Auto-playing carousel with touch/swipe support
- 📱 **Mobile Responsive**: Adapts from 1 to 4 columns based on screen size
- ⚙️ **Highly Configurable**: Extensive settings for customization
- 🔄 **Smart Caching**: Reduces API calls with configurable cache duration
- 🎯 **Per-Product Settings**: Override place ID per product
- 🌍 **Multi-language**: Supports 9 languages (en, ar, bn, es, fr, hi, id, tr, vi)
- ♿ **Accessible**: ARIA labels and keyboard navigation support
- 🎨 **Theme Independent**: Works with all Botble themes

## Installation

### 1. Copy Plugin Files

Copy the `fob-google-reviews` folder to `platform/plugins/`

### 2. Build Assets

The plugin uses webpack to compile SCSS and JavaScript files. Build the assets:

```bash
# Development build
npm run dev

# Production build
npm run prod

# Or build specific plugin
npm run dev -- --mix-config=platform/plugins/fob-google-reviews/webpack.mix.js
```

This will compile:
- `resources/sass/google-reviews.scss` → `public/vendor/core/plugins/fob-google-reviews/css/google-reviews.css`
- `resources/js/google-reviews.js` → `public/vendor/core/plugins/fob-google-reviews/js/google-reviews.js`

In production, files are also copied to `platform/plugins/fob-google-reviews/public/` for fallback.

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Seed Sample Reviews (Optional)

If using manual mode, you can seed sample reviews:

```bash
php artisan db:seed --class="FriendsOfBotble\\GoogleReviews\\Database\\Seeders\\GoogleReviewsSeeder"
```

This will create 10 sample reviews in the database.

### 5. Activate Plugin

Go to **Admin Panel → Plugins** and activate "FOB Google Reviews"

## Configuration

### Review Source Modes

The plugin supports two modes for displaying reviews:

#### 1. Manual Mode (Default)

- Reviews stored in database
- Full control over review content
- No API costs
- No external dependencies
- Easy to manage via seeder or admin panel

**Use Case**: When you want complete control over reviews, don't have Google API access, or want to curate specific reviews.

**Setup**:
1. Go to Settings → Google Reviews
2. Select "Manual (Database)" as Review Source
3. Run seeder or add reviews manually to `google_reviews_data` table

#### 2. Google API Mode

- Fetches real reviews from Google My Business
- Automatic updates
- Shows authentic customer reviews
- Requires Google Places API key

**Use Case**: When you want to display real Google reviews automatically.

**Setup**:
1. Get Google API Key (see below)
2. Go to Settings → Google Reviews
3. Select "Google API" as Review Source
4. Enter API Key and Place ID

### 1. Get Google API Key (For API Mode)

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing one
3. Enable **Google Places API**
4. Create an API key from **Credentials** section
5. (Optional) Restrict the API key to Places API only

### 2. Get Place ID

**Method 1: Using Place ID Finder**
1. Visit [Google Place ID Finder](https://developers.google.com/maps/documentation/places/web-service/place-id)
2. Search for your business
3. Copy the Place ID

**Method 2: Using Google Maps**
1. Open Google Maps
2. Search for your business
3. The Place ID is in the URL after `!1s` or use the Share button

### 3. Plugin Settings

Go to **Admin Panel → Settings → Google Reviews**

Configure the following:

#### API Settings
- **Google API Key**: Your Google Places API key
- **Default Place ID**: Your Google Business place ID
- **Business Name**: Override business name (optional)

#### Display Settings
- **Display Type**: Choose Carousel, Grid, or List
- **Maximum Reviews**: How many reviews to show (1-20)
- **Minimum Rating**: Filter reviews by minimum stars (0-5)

#### Visibility
- **Show on Product Pages**: Display on product detail pages
- **Show on Homepage**: Display on homepage
- **Show "View All Reviews" Button**: Link to Google reviews page

#### Carousel Settings
- **Enable Autoplay**: Auto-advance carousel
- **Autoplay Speed**: Time between slides (1000-30000ms)

#### Performance
- **Auto Refresh Reviews**: Automatically refresh cached data
- **Cache Duration**: How long to cache reviews (5-1440 minutes)

## Managing Manual Reviews

### Database Table Structure

Manual reviews are stored in the `google_reviews_data` table with these fields:

- `author_name` - Reviewer's name (required)
- `author_url` - Link to reviewer profile (optional)
- `profile_photo_url` - Avatar URL (optional)
- `rating` - Star rating (1-5)
- `text` - Review content
- `review_date` - When review was posted
- `is_active` - Show/hide review
- `order` - Display order (lower = first)

### Adding Reviews Manually

**Via Database:**

```sql
INSERT INTO google_reviews_data (author_name, rating, text, review_date, is_active, order, created_at, updated_at)
VALUES ('John Doe', 5, 'Great product!', NOW(), 1, 1, NOW(), NOW());
```

**Via Seeder:**

The seeder creates 10 sample reviews. You can modify `src/Database/Seeders/GoogleReviewsSeeder.php` to add your own reviews.

**Via Laravel Tinker:**

```bash
php artisan tinker
```

```php
FriendsOfBotble\GoogleReviews\Models\GoogleReviewData::create([
    'author_name' => 'Jane Smith',
    'rating' => 5,
    'text' => 'Excellent service and quality!',
    'review_date' => now()->subWeeks(2),
    'is_active' => true,
    'order' => 1
]);
```

### Customizing Seeder Data

Edit `src/Database/Seeders/GoogleReviewsSeeder.php`:

```php
$reviews = [
    [
        'author_name' => 'Your Customer Name',
        'author_url' => 'https://example.com/profile',
        'profile_photo_url' => null, // or image URL
        'rating' => 5,
        'text' => 'Your review text here...',
        'review_date' => now()->subWeeks(1),
        'is_active' => true,
        'order' => 1,
    ],
    // Add more reviews...
];
```

Then run:
```bash
php artisan db:seed --class="FriendsOfBotble\\GoogleReviews\\Database\\Seeders\\GoogleReviewsSeeder"
```

## Usage

### Automatic Display

The widget automatically displays on product detail pages (in the comment section area) if enabled in settings.

### Per-Product Configuration

1. Edit any product
2. Scroll to **Google Reviews** metabox
3. Enable Google Reviews for this product
4. (Optional) Add custom Place ID to show different location reviews

### Shortcode Usage

You can place the Google Reviews widget anywhere on your site using the shortcode.

#### Using the Shortcode

**In Page Content (Visual Editor):**
1. Edit any page
2. Click the **Shortcode** button in the editor
3. Select **Google Reviews** from the list
4. Insert the shortcode

**Manual Shortcode:**
```
[google-reviews][/google-reviews]
```

**In Blade Templates:**
```php
{!! Shortcode::compile('[google-reviews][/google-reviews]') !!}
```

**In PHP Code:**
```php
echo do_shortcode('[google-reviews][/google-reviews]');
```

#### Shortcode Features

- Uses global plugin settings (source mode, display options)
- Fully responsive carousel
- Auto-play enabled by default
- Works on any page or post
- Inherits all styling from the main widget

## Widget Features

### Header Section
- Google logo
- Business name
- Overall rating with stars
- Total review count
- "Powered by Google" attribution

### Review Cards
- Reviewer avatar (or initial bubble if no photo)
- Reviewer name
- Star rating
- Relative time ("2 weeks ago")
- Review text with "Read more" for long reviews

### Carousel Navigation
- Previous/Next buttons
- Dot indicators
- Touch/swipe support on mobile
- Keyboard navigation
- Auto-play with pause on hover

### Responsive Layout
- **Mobile (< 768px)**: 1 card
- **Tablet (768px - 1023px)**: 2 cards
- **Desktop (1024px - 1279px)**: 3 cards
- **Large Desktop (≥ 1280px)**: 4 cards

## Development

### Asset Structure

```
platform/plugins/fob-google-reviews/
├── webpack.mix.js           # Webpack configuration
├── resources/
│   ├── sass/
│   │   └── google-reviews.scss   # Source SCSS file
│   └── js/
│       └── google-reviews.js     # Source JavaScript file
└── public/                  # Compiled assets (production)
    ├── css/
    │   └── google-reviews.css
    └── js/
        └── google-reviews.js
```

### Building Assets

During development:

```bash
# Watch for changes
npm run watch

# Build once
npm run dev
```

For production deployment:

```bash
# Build and minify
npm run prod
```

The production build will automatically copy compiled files to the `public/` folder within the plugin for fallback.

### Modifying Styles

1. Edit `resources/sass/google-reviews.scss`
2. Run `npm run dev` or `npm run watch`
3. Compiled CSS will be in `public/vendor/core/plugins/fob-google-reviews/css/`

### Modifying JavaScript

1. Edit `resources/js/google-reviews.js`
2. Run `npm run dev` or `npm run watch`
3. Compiled JS will be in `public/vendor/core/plugins/fob-google-reviews/js/`

## Styling

The widget is completely self-contained with its own CSS. It won't conflict with theme styles.

### CSS Classes

All classes are prefixed with `fob-gr-` to avoid conflicts:

- `.fob-google-reviews-widget` - Main container
- `.fob-gr-header` - Header section
- `.fob-gr-review-card` - Individual review card
- `.fob-gr-nav-button` - Navigation buttons
- `.fob-gr-dot` - Carousel indicators

### SCSS Variables

The SCSS file uses variables for easy customization:

```scss
$gr-primary-color: #1a73e8;     // Blue color
$gr-star-color: #fbbc04;         // Yellow/gold stars
$gr-text-primary: #202124;       // Dark text
$gr-text-secondary: #5f6368;     // Gray text
$gr-border-color: #e8eaed;       // Light gray borders
```

### Customization

To customize appearance, edit `resources/sass/google-reviews.scss` and rebuild:

```scss
// Change primary color
$gr-primary-color: #ff6b6b;

// Change star color
$gr-star-color: #ffa500;

// Override specific elements
.fob-gr-review-card {
    background: #f9f9f9;
    border-radius: 12px;
}
```

Then run:
```bash
npm run dev
```

## JavaScript API

### Initialize Widget Manually

```javascript
const widget = document.querySelector('.fob-google-reviews-widget');
const instance = new GoogleReviewsWidget(widget);
```

### Methods

```javascript
instance.next();           // Go to next slide
instance.prev();           // Go to previous slide
instance.goToSlide(2);     // Go to specific slide
instance.startAutoPlay();  // Start auto-play
instance.stopAutoPlay();   // Stop auto-play
```

## Troubleshooting

### No Reviews Showing

**Check:**
1. API key is valid and Places API is enabled
2. Place ID is correct
3. Cache duration - try clearing cache
4. Browser console for errors

**Clear Cache:**
```bash
php artisan cache:clear
```

### Styling Issues

**Check:**
1. Assets are published: `php artisan vendor:publish --tag=cms-public --force`
2. CSS file exists at: `public/vendor/core/plugins/fob-google-reviews/css/google-reviews.css`
3. No theme CSS conflicts

### Carousel Not Working

**Check:**
1. JavaScript file loaded correctly
2. Browser console for errors
3. Clear browser cache

## API Limits

Google Places API has usage limits:

- **Free Tier**:
  - $200 monthly credit (~40,000 requests)
  - Basic Data: $17 per 1,000 requests
  - Contact Data: $3 per 1,000 requests

**Optimization Tips:**
- Increase cache duration (default: 60 minutes)
- Set appropriate max reviews limit
- Use per-product place IDs only when needed

## Performance

### Caching Strategy

The plugin implements intelligent caching:

1. Reviews cached for configured duration
2. Separate cache per place ID
3. Cache automatically refreshed based on settings
4. Manual cache clear available

### Best Practices

- Set cache duration to at least 60 minutes
- Limit max reviews to 5-10 for best performance
- Enable autoplay for better engagement
- Use minimum rating filter to show best reviews

## Security

- API keys stored securely in database
- XSS protection on review text
- CSRF protection on all forms
- Sanitized user inputs

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (iOS Safari, Chrome)

## Credits

- **Author**: Friends Of Botble
- **Based On**: eapps.com Google Reviews widget design
- **License**: MIT
- **Version**: 1.0.0

## Support

For issues, questions, or feature requests:

1. Check documentation first
2. Search existing issues
3. Create new issue with details

## Changelog

### Version 1.0.0 (2024-03-XX)
- Initial release
- Professional carousel widget
- Full Google Places API integration
- Per-product configuration
- Multi-language support
- Responsive design
- Accessibility features

## License

MIT License - Feel free to use in your projects.
