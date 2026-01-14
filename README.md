
# Search songs by name, artist, or album
GET /api/songs?search=rock&sort_by=plays_count&sort_order=desc

# Search artists by name
GET /api/artists?search=john&sort_by=name&sort_order=asc

# Search albums
GET /api/albums?search=summer&sort_by=release_date&sort_order=desc

# Unified search across all types
GET /api/search?q=music&type=all&sort_by=relevance

# Search only songs
GET /api/search?q=rock&type=songs&sort_by=plays_count&sort_order=desc


API endpoints
Individual resource endpoints with search & sort:
GET /api/songs?search=query&sort_by=title&sort_order=asc&per_page=20
GET /api/artists?search=query&sort_by=name&sort_order=asc&per_page=20
GET /api/albums?search=query&sort_by=title&sort_order=asc&per_page=20
GET /api/playlists?search=query&sort_by=name&sort_order=asc&per_page=20
Unified search endpoint:
GET /api/search?q=query&type=all&sort_by=relevance&sort_order=desc&per_page=20
Frontend routes
Individual resource routes with search & sort:
GET /songs?search=query&sort_by=title&sort_order=asc
GET /artists?search=query&sort_by=name&sort_order=asc
GET /albums?search=query&sort_by=title&sort_order=asc
GET /playlists?search=query&sort_by=name&sort_order=asc
Unified search route:
GET /search?q=query&type=all&sort_by=relevance&sort_order=desc
Query parameters