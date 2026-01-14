# API Testing Guide

## Base URL
```
http://127.0.0.1:8000/api
```

## Authentication

### 1. Register
```bash
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

### 2. Login
```bash
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}

Response:
{
  "success": true,
  "token": "1|xxxxxxxxxxxxx",
  "user": { ... }
}
```

### 3. Use Token
Add to headers:
```
Authorization: Bearer {token}
```

**Note**: All auth responses now include `onboarding_completed` field:
```json
{
  "success": true,
  "user": { ... },
  "token": "1|xxxxxxxxxxxxx",
  "onboarding_completed": false
}
```

## Home Endpoints

### Get Home Data
**GET** `/api/home`
- **Auth**: Optional
- **Description**: Get featured songs, recent songs, albums, artists, and playlists
- **Response**:
```json
{
  "success": true,
  "data": {
    "featured_songs": [...],  // Prioritized by user preferences
    "recent_songs": [...],    // Latest 10 songs
    "featured_albums": [...],
    "featured_artists": [...],
    "recent_playlists": [...]
  },
  "meta": {
    "user_playlists": [...]  // If authenticated
  }
}
```

## Onboarding Endpoints

### Get Onboarding Data
**GET** `/api/onboarding`
- **Auth**: Required (Bearer Token)
- **Description**: Get artists, categories, and languages for onboarding
- **Response**:
```json
{
  "success": true,
  "completed": false,
  "data": {
    "artists": [
      {
        "id": 1,
        "name": "Artist Name",
        "image": "url",
        "songs_count": 10
      }
    ],
    "categories": [
      {
        "id": 1,
        "name": "Category Name",
        "slug": "category-slug"
      }
    ],
    "languages": ["English", "Spanish"]
  }
}
```

### Complete Onboarding
**POST** `/api/onboarding`
- **Auth**: Required (Bearer Token)
- **Body**:
```json
{
  "artists": [1, 2, 3],
  "languages": ["English", "Spanish"],
  "categories": ["Pop", "Rock"]
}
```
- **Response**:
```json
{
  "success": true,
  "message": "Welcome! Your preferences have been saved.",
  "data": {
    "preference": {
      "preferred_languages": ["English", "Spanish"],
      "preferred_categories": ["Pop", "Rock"],
      "onboarding_completed": true
    },
    "followed_artists_count": 3
  }
}
```

## Playlist Endpoints

### Get All Public Playlists
```bash
GET /api/playlists
```

### Get My Playlists
```bash
GET /api/my-playlists
Authorization: Bearer {token}
```

### Create Playlist
```bash
POST /api/playlists
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "My Playlist",
  "description": "Description here",
  "is_public": true,
  "cover_image": (file) // optional
}
```

### Get Playlist Details
```bash
GET /api/playlists/{id}
Authorization: Bearer {token}
```

### Update Playlist
```bash
PUT /api/playlists/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "Updated Name",
  "description": "Updated description",
  "is_public": false
}
```

### Delete Playlist
```bash
DELETE /api/playlists/{id}
Authorization: Bearer {token}
```

### Add Song to Playlist
```bash
POST /api/playlists/{playlist_id}/add-song
Authorization: Bearer {token}
Content-Type: application/json

{
  "song_id": 1
}

Response:
{
  "success": true,
  "message": "Song added to playlist!",
  "data": {
    "playlist_id": 1,
    "song_id": 1
  }
}
```

### Remove Song from Playlist
```bash
DELETE /api/playlists/{playlist_id}/songs/{song_id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Song removed from playlist!",
  "data": {
    "playlist_id": 1,
    "song_id": 1
  }
}
```

## Playlist Information in Song Responses

When authenticated, song responses include playlist information:

### Song Response with Playlist Info
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Song Title",
    "artist": {...},
    "in_playlists": [
      {
        "id": 1,
        "name": "My Playlist"
      }
    ],
    "available_playlists": [
      {
        "id": 2,
        "name": "Another Playlist"
      }
    ]
  },
  "meta": {
    "user_playlists": [
      {
        "id": 1,
        "name": "My Playlist"
      },
      {
        "id": 2,
        "name": "Another Playlist"
      }
    ]
  }
}
```

### Usage in Mobile App
- `in_playlists`: Array of playlists that already contain this song (show "Remove" option)
- `available_playlists`: Array of playlists that don't contain this song (show "Add" option)
- `user_playlists`: All user's playlists (for reference)

### Save Playlist
```bash
POST /api/playlists/{id}/save
Authorization: Bearer {token}
```

### Unsave Playlist
```bash
POST /api/playlists/{id}/unsave
Authorization: Bearer {token}
```

### Share Playlist
```bash
POST /api/playlists/{id}/share
Authorization: Bearer {token}
```

### Toggle Playlist Public/Private
```bash
POST /api/playlists/{id}/toggle-public
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Playlist is now public.",
  "data": {
    "playlist_id": 1,
    "is_public": true
  }
}
```

## Songs Endpoints

### Get All Songs
```bash
GET /api/songs?search=query&sort_by=title&sort_order=asc
```

### Get Song Details
```bash
GET /api/songs/{id}
```

### Play Song (Requires Subscription)
```bash
GET /api/songs/{id}/play
Authorization: Bearer {token}
```

## Testing with cURL

### Example: Add Song to Playlist
```bash
curl -X POST http://127.0.0.1:8000/api/playlists/1/add-song \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "song_id": 1
  }'
```

### Example: Create Playlist
```bash
curl -X POST http://127.0.0.1:8000/api/playlists \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json" \
  -F "name=My New Playlist" \
  -F "description=Playlist description" \
  -F "is_public=true"
```

## Common Response Formats

### Success Response
```json
{
  "success": true,
  "message": "Operation successful",
  "data": { ... }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Error message",
  "errors": { ... } // for validation errors
}
```

## Song Like/Unlike

### Like Song
**POST** `/api/songs/{song}/like`
- **Auth**: Required (Bearer Token)
- **Description**: Like a song. If already liked, returns error.
- **Response**:
```json
{
  "success": true,
  "message": "Song liked!",
  "data": {
    "is_liked": true,
    "likes_count": 10
  }
}
```

### Unlike Song
**POST** `/api/songs/{song}/unlike`
- **Auth**: Required (Bearer Token)
- **Description**: Unlike a song. If not liked, returns error.
- **Response**:
```json
{
  "success": true,
  "message": "Song unliked",
  "data": {
    "is_liked": false,
    "likes_count": 9
  }
}
```

**Note**: All song responses now include `is_liked` and `likes_count` fields when authenticated.

## Status Codes

- `200` - Success
- `201` - Created
- `400` - Bad Request (e.g., already liked/following)
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

