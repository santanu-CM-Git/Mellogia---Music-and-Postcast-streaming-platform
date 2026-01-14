# Mellogia API Endpoints List

Base URL: `/api`

---

## 🔓 PUBLIC ROUTES (No Authentication Required)

### Home & Search
- `GET /api/home` - Get home page data
- `GET /api/search` - Search for songs, artists, albums, playlists

### Artists
- `GET /api/artists` - Get list of artists
- `GET /api/artists/{artist}` - Get artist details

### Albums
- `GET /api/albums` - Get list of albums
- `GET /api/albums/{album}` - Get album details

### Songs
- `GET /api/songs` - Get list of songs
- `GET /api/songs/{song}` - Get song details
- `GET /api/songs/{song}/shared` - Get shared song details

### Playlists
- `GET /api/playlists` - Get list of playlists
- `GET /api/playlists/shared/{token}` - Get shared playlist by token
- `GET /api/playlists/public/{playlist}` - Get public playlist details

### Genres
- `GET /api/genres` - Get list of active genres

### Languages
- `GET /api/languages` - Get list of active languages

### Streaming
- `GET /api/stream/{token}` - Stream song (token-based, no auth required)

---

## 🔐 AUTHENTICATION ROUTES

### User Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - Login user
- `POST /api/logout` - Logout user (Requires: auth:sanctum)
- `GET /api/user` - Get current user details (Requires: auth:sanctum)

### OAuth
- `GET /api/auth/google` - Google OAuth redirect
- `GET /api/auth/google/callback` - Google OAuth callback

---

## 💳 PAYMENT & WEBHOOKS

- `POST /api/stripe/webhook` - Stripe webhook handler (No auth required)

---

## 🔒 PROTECTED ROUTES (Requires: auth:sanctum)

### Onboarding
- `GET /api/onboarding` - Get onboarding status
- `POST /api/onboarding` - Complete onboarding

### Songs (Protected)
- `GET /api/songs/{song}/play` - Play song (Requires: subscription)
- `GET /api/songs/{song}/stream-token` - Generate stream token (Requires: subscription)

### Subscriptions
- `GET /api/subscriptions` - Get available subscriptions
- `POST /api/subscriptions/{subscription}/subscribe` - Subscribe to a plan
- `GET /api/my-subscription` - Get current user subscription

### Stripe Payments
- `POST /api/stripe/create-payment-intent/{subscription}` - Create payment intent
- `POST /api/stripe/confirm-payment` - Confirm payment

### Artist Profile
- `GET /api/artist-profile/create` - Get artist profile creation form
- `POST /api/artist-profile` - Create artist profile
- `GET /api/artist-profile` - Get current user's artist profile

### Artist Dashboard (Requires: artist middleware)
All routes prefixed with `/api/artist`

#### Dashboard Overview
- `GET /api/artist` - Get artist dashboard overview

#### Songs Management
- `GET /api/artist/songs` - Get artist's songs list
- `POST /api/artist/songs` - Create new song
- `GET /api/artist/songs/{song}` - Get song details
- `PUT /api/artist/songs/{song}` - Update song
- `POST /api/artist/songs/{song}/toggle-public` - Toggle song public/private
- `DELETE /api/artist/songs/{song}` - Delete song

#### Albums Management
- `GET /api/artist/albums` - Get artist's albums list
- `POST /api/artist/albums` - Create new album
- `GET /api/artist/albums/{album}` - Get album details
- `PUT /api/artist/albums/{album}` - Update album
- `POST /api/artist/albums/{album}/toggle-public` - Toggle album public/private
- `DELETE /api/artist/albums/{album}` - Delete album

### Playlist Management
- `GET /api/my-playlists` - Get user's playlists
- `POST /api/playlists` - Create playlist
- `GET /api/playlists/{playlist}` - Get playlist details
- `PUT /api/playlists/{playlist}` - Update playlist
- `DELETE /api/playlists/{playlist}` - Delete playlist
- `POST /api/playlists/{playlist}/add-song` - Add song to playlist
- `DELETE /api/playlists/{playlist}/songs/{song}` - Remove song from playlist
- `POST /api/playlists/{playlist}/save` - Save playlist
- `POST /api/playlists/{playlist}/unsave` - Unsave playlist
- `POST /api/playlists/{playlist}/share` - Share playlist
- `POST /api/playlists/{playlist}/toggle-public` - Toggle playlist public/private
- `POST /api/songs/{song}/share` - Share song

### Artist Interactions
- `POST /api/artists/{artist}/follow` - Follow artist
- `POST /api/artists/{artist}/unfollow` - Unfollow artist

### Song Interactions
- `POST /api/songs/{song}/like` - Like song
- `POST /api/songs/{song}/unlike` - Unlike song

---

## 📝 Notes

- All routes use JSON format
- Protected routes require Bearer token in Authorization header: `Authorization: Bearer {token}`
- Artist dashboard routes require user to have an artist profile
- Subscription routes require active subscription
- Base URL prefix: `/api`
- Replace `{artist}`, `{song}`, `{album}`, `{playlist}`, `{subscription}`, `{token}` with actual IDs/tokens

---

**Total Endpoints: 58**


