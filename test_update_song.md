# Test Update Song API

## Endpoint
```
PATCH http://127.0.0.1:8000/api/artist/songs/5
```

## Test Case 1: Update Title Only

### Request
```http
PATCH /api/artist/songs/5
Authorization: Bearer {your_token}
Content-Type: application/json

{
    "title": "Updated Song Title"
}
```

### Expected Response
```json
{
    "success": true,
    "message": "Song updated successfully!",
    "data": {
        "id": 5,
        "title": "Updated Song Title",
        ...
    }
}
```

## Test Case 2: Update Title with cURL

```bash
curl -X PATCH "http://127.0.0.1:8000/api/artist/songs/5" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{"title": "New Song Title"}'
```

## Test Case 3: Update Title with Postman/Insomnia

**Method:** PATCH  
**URL:** `http://127.0.0.1:8000/api/artist/songs/5`  
**Headers:**
- `Authorization: Bearer YOUR_TOKEN`
- `Content-Type: application/json`

**Body (JSON):**
```json
{
    "title": "My Updated Title"
}
```

## Potential Issues Fixed:

1. ✅ Tags handling - Now safely handles null/empty tags
2. ✅ Title validation - Fixed validation rule
3. ✅ Empty updates - Handles case when no fields are provided

## Notes:

- Make sure you're authenticated (Bearer token required)
- Make sure song ID 5 belongs to your user account
- Make sure you have an artist profile

