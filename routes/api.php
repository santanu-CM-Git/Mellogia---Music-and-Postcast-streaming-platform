<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ArtistController;
use App\Http\Controllers\Api\ArtistDashboardController;
use App\Http\Controllers\Api\ArtistProfileController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\PlaylistController;
use App\Http\Controllers\Api\SongController;
use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/home', [HomeController::class, 'index'])->name('api.home');
Route::get('/search', [\App\Http\Controllers\Api\SearchController::class, 'search'])->name('api.search');
// Route::get('/artists', [ArtistController::class, 'index'])->name('api.artists.index');


// Route::get('/albums', [\App\Http\Controllers\Api\AlbumController::class, 'index'])->name('api.albums.index');


Route::get('/playlists', [PlaylistController::class, 'index'])->name('api.playlists.index');
Route::get('/playlists/shared/{token}', [PlaylistController::class, 'shared'])->name('api.playlists.shared');
// Route::get('/songs', [SongController::class, 'index'])->name('api.songs.index');

Route::get('/songs/{song}/shared', [PlaylistController::class, 'sharedSong'])->name('api.songs.shared');
Route::get('/playlists/public/{playlist}', [PlaylistController::class, 'publicShow'])->name('api.playlists.public-show');
Route::get('/genres', [GenreController::class, 'index'])->name('api.genres.index');

Route::get('/languages', [LanguageController::class, 'index'])->name('api.languages.index');

Route::get('/categories', [CategoryController::class, 'index'])->name('api.categories.index');

Route::get('/artists/popular', [ArtistController::class, 'popular'])->name('api.artists.popular');

// Active subscriptions (public – for pricing page)
Route::get('/subscriptions/active', [\App\Http\Controllers\Api\SubscriptionController::class, 'active'])->name('api.subscriptions.active');

// Authentication routes
Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/send-otp', [AuthController::class, 'sendOtp'])->name('api.send-otp');
Route::post('/login', [AuthController::class, 'login'])->name('api.login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum')->name('api.logout');
Route::get('/user', [AuthController::class, 'user'])->middleware('auth:sanctum')->name('api.user');
Route::post('/user/profile-update', [AuthController::class, 'updateProfile'])->middleware('auth:sanctum')->name('api.profile-update');

// Google OAuth routes
Route::get('/auth/google', [AuthController::class, 'googleRedirect'])->name('api.google.login');
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('api.google.callback');

// Stripe webhook (must be outside auth middleware)
Route::post('/stripe/webhook', [\App\Http\Controllers\StripeWebhookController::class, 'handleWebhook'])->name('api.stripe.webhook');

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Onboarding routes
    Route::get('/onboarding', [\App\Http\Controllers\Api\OnboardingController::class, 'show'])->name('api.onboarding.show');
    Route::post('/onboarding', [\App\Http\Controllers\Api\OnboardingController::class, 'store'])->name('api.onboarding.store');

    // Songs
    Route::get('/songs/recommended', [\App\Http\Controllers\Api\SongController::class, 'recommended'])->name('api.songs.recommended');
    Route::get('/songs/latest', [\App\Http\Controllers\Api\SongController::class, 'latest'])->name('api.songs.latest');
    Route::get('/songs/liked', [\App\Http\Controllers\Api\SongController::class, 'likedSongs'])->name('api.songs.liked');
    Route::get('/songs/recently-played', [\App\Http\Controllers\Api\SongController::class, 'recentlyPlayed'])->name('api.songs.recently-played');
    Route::post('/songs/{song}/record-play', [\App\Http\Controllers\Api\SongController::class, 'recordPlay'])->name('api.songs.record-play');
    Route::post('/songs/{song}/toggle-like', [\App\Http\Controllers\Api\SongController::class, 'toggleLike'])->name('api.songs.toggle-like');
    Route::get('/songs/details/{song}', [\App\Http\Controllers\Api\SongController::class, 'songDetails'])->name('api.songs.details');
// Route::get('/songs/{song}', [\App\Http\Controllers\Api\SongController::class, 'show'])->where('song', '^(?!recommended$|liked$|latest$|details$).+')->name('api.songs.show');

    // Albums
    Route::get('/albums/biggest-hits', [\App\Http\Controllers\Api\AlbumController::class, 'biggestHits'])->name('api.albums.biggest-hits');
    Route::get('/albums/liked', [\App\Http\Controllers\Api\AlbumController::class, 'likedAlbums'])->name('api.albums.liked');
    Route::get('/albums/details/{album}', [\App\Http\Controllers\Api\AlbumController::class, 'albumDetails'])->name('api.albums.details');
    Route::post('/albums/{album}/toggle-like', [\App\Http\Controllers\Api\AlbumController::class, 'toggleLike'])->name('api.albums.toggle-like');
    Route::post('/albums/{album}/share', [\App\Http\Controllers\Api\AlbumController::class, 'share'])->name('api.albums.share');
    // Route::get('/albums/{album}', [\App\Http\Controllers\Api\AlbumController::class, 'show'])->where('album', '^(?!biggest-hits$|toggle-like$|liked$|details$).+')->name('api.albums.show');



    // Genres
    Route::get('/genres/trending', [\App\Http\Controllers\Api\GenreController::class, 'trendingByGenre'])->name('api.genres.trending');
    Route::get('/genres/liked', [\App\Http\Controllers\Api\GenreController::class, 'likedGenres'])->name('api.genres.liked');
    Route::post('/genres/{genre}/toggle-like', [\App\Http\Controllers\Api\GenreController::class, 'toggleLike'])->name('api.genres.toggle-like');

    // Languages
    Route::get('/languages/liked', [LanguageController::class, 'likedLanguages'])->name('api.languages.liked');
    Route::post('/languages/{language}/toggle-like', [LanguageController::class, 'toggleLike'])->name('api.languages.toggle-like');

    // Podcasts
    Route::get('/podcasts/liked', [\App\Http\Controllers\Api\PodcastController::class, 'likedPodcasts'])->name('api.podcasts.liked');
    Route::get('/podcasts/purchased', [\App\Http\Controllers\Api\PodcastController::class, 'purchasedPodcasts'])->name('api.podcasts.purchased');
    Route::post('/podcasts/{podcast}/toggle-like', [\App\Http\Controllers\Api\PodcastController::class, 'toggleLike'])->name('api.podcasts.toggle-like');
    Route::post('/podcasts/{podcast}/purchase', [\App\Http\Controllers\Api\PodcastController::class, 'purchase'])->name('api.podcasts.purchase');
    Route::post('/podcasts/{podcast}/share', [\App\Http\Controllers\Api\PodcastController::class, 'share'])->name('api.podcasts.share');
    Route::get('/categories/{category}/podcasts', [CategoryController::class, 'podcasts'])->name('api.categories.podcasts');
    Route::get('/podcasts', [\App\Http\Controllers\Api\PodcastController::class, 'all'])->name('api.podcasts.all');
    Route::get('/podcasts/{podcast}', [\App\Http\Controllers\Api\PodcastController::class, 'show'])->name('api.podcasts.show');

    // Artists
    Route::get('/artists/{artist}/details', [\App\Http\Controllers\Api\ArtistController::class, 'artistDetails'])->name('api.artists.details');
    // Route::get('/artists/{artist}', [\App\Http\Controllers\Api\ArtistController::class, 'show'])->where('artist', '^(?!popular$|details$).+')->name('api.artists.show');
    Route::post('/artists/{artist}/toggle-follow', [\App\Http\Controllers\Api\ArtistController::class, 'toggleFollow'])->name('api.artists.toggle-follow');
    Route::get('/my-following', [\App\Http\Controllers\Api\ArtistController::class, 'following'])->name('api.my-following');

    // Route::get('/songs/{song}/play', [\App\Http\Controllers\Api\SongController::class, 'play'])->name('api.songs.play')->middleware('subscription');
    // Route::get('/songs/{song}/stream-token', [\App\Http\Controllers\SecureStreamController::class, 'generateToken'])->name('api.songs.stream-token')->middleware('subscription');

    // Subscriptions
    Route::get('/subscriptions', [\App\Http\Controllers\Api\SubscriptionController::class, 'index'])->name('api.subscriptions.index');
    Route::get('/subscriptions/my-plan', [\App\Http\Controllers\Api\SubscriptionController::class, 'myActivePlan'])->name('api.subscriptions.my-plan');
    Route::post('/subscriptions/{subscription}/subscribe', [\App\Http\Controllers\Api\SubscriptionController::class, 'subscribe'])->name('api.subscriptions.subscribe');
    Route::get('/my-subscription', [\App\Http\Controllers\Api\SubscriptionController::class, 'mySubscription'])->name('api.subscriptions.my');

    // Stripe payment routes
    Route::post('/stripe/create-payment-intent/{subscription}', [\App\Http\Controllers\Api\StripeController::class, 'createPaymentIntent'])->name('api.stripe.create-payment-intent');
    Route::post('/stripe/confirm-payment', [\App\Http\Controllers\Api\StripeController::class, 'confirmPayment'])->name('api.stripe.confirm-payment');

    // Billing – all payments for the current user
    Route::get('/billing', [\App\Http\Controllers\Api\BillingController::class, 'index'])->name('api.billing.index');

    // User transactions
    Route::get('/my-transactions', [\App\Http\Controllers\Api\UserTransactionController::class, 'index'])->name('api.my-transactions');

    // Playlist management routes
    Route::get('/my-playlists', [\App\Http\Controllers\Api\PlaylistController::class, 'myPlaylists'])->name('api.playlists.my');
    Route::post('/playlists', [\App\Http\Controllers\Api\PlaylistController::class, 'store'])->name('api.playlists.store');
    Route::get('/playlists/{playlist}/details', [\App\Http\Controllers\Api\PlaylistController::class, 'playlistDetails'])->name('api.playlists.details');
    // Route::get('/playlists/{playlist}', [PlaylistController::class, 'show'])->name('api.playlists.show');
    Route::match(['post', 'put', 'patch'], '/playlists/{playlist}', [\App\Http\Controllers\Api\PlaylistController::class, 'update'])->name('api.playlists.update');
    Route::delete('/playlists/{playlist}', [\App\Http\Controllers\Api\PlaylistController::class, 'destroy'])->name('api.playlists.destroy');
    Route::post('/playlists/{playlist}/delete', [\App\Http\Controllers\Api\PlaylistController::class, 'destroy'])->name('api.playlists.destroy.post');
    Route::post('/playlists/{playlist}/toggle-song', [\App\Http\Controllers\Api\PlaylistController::class, 'addSong'])->name('api.playlists.add-song');
    // Route::delete('/playlists/{playlist}/songs/{song}', [\App\Http\Controllers\Api\PlaylistController::class, 'removeSong'])->name('api.playlists.remove-song');
    // Route::post('/playlists/{playlist}/save', [PlaylistController::class, 'savePlaylist'])->name('api.playlists.save');
    // Route::post('/playlists/{playlist}/unsave', [PlaylistController::class, 'unsavePlaylist'])->name('api.playlists.unsave');
    // Route::post('/playlists/{playlist}/share', [PlaylistController::class, 'share'])->name('api.playlists.share');
    // Route::post('/playlists/{playlist}/toggle-public', [PlaylistController::class, 'togglePublic'])->name('api.playlists.toggle-public');
    Route::post('/songs/{song}/share', [\App\Http\Controllers\Api\PlaylistController::class, 'shareSong'])->name('api.songs.share');

    // User -> Artist follow/unfollow routes

    // Route::post('/artists/{artist}/follow', [ArtistController::class, 'follow'])->name('api.artists.follow');
    // Route::post('/artists/{artist}/unfollow', [ArtistController::class, 'unfollow'])->name('api.artists.unfollow');


    // Song like/unlike routes
    // Route::post('/songs/{song}/like', [SongController::class, 'like'])->name('api.songs.like');
    // Route::post('/songs/{song}/unlike', [SongController::class, 'unlike'])->name('api.songs.unlike');















    // Artist profile API: /api/artist-profile
    Route::prefix('artist-profile')->name('api.artist-profile.')->group(function () {
        Route::get('create', [\App\Http\Controllers\Api\ArtistProfileController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Api\ArtistProfileController::class, 'store'])->name('store');
        Route::get('/', [\App\Http\Controllers\Api\ArtistProfileController::class, 'show'])->name('show');
        Route::match(['put', 'patch'], '/', [\App\Http\Controllers\Api\ArtistProfileController::class, 'update'])->name('update');
    });

    // Artist Dashboard routes
    Route::prefix('artist')->name('api-artist-dashboard.')->middleware(['artist'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'index'])->name('index');

        // Podcast routes
        Route::get('/podcasts', [\App\Http\Controllers\Api\PodcastController::class, 'index'])->name('podcasts.index');
        Route::post('/podcasts', [\App\Http\Controllers\Api\PodcastController::class, 'store'])->name('podcasts.store');
        Route::post('/podcasts/{podcast}/update', [\App\Http\Controllers\Api\PodcastController::class, 'update'])->name('podcasts.update');

        // Songs routes
        Route::get('/songs', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'songs'])->name('songs'); //=>
        Route::get('/songs/without-album', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'songsWithoutAlbum'])->name('songs.without-album'); //=> this is not changable talk to manager....
        Route::get('/songs/without-album/{song}', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'showSongWithoutAlbum'])->name('songs.without-album.show'); //=> this is not changable talk to manager....
        Route::post('/songs', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'storeSong'])->name('songs.store'); //=>
        Route::get('/songs/{song}', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'showSong'])->name('songs.show'); //=>
        Route::match(['post', 'put', 'patch'], '/songs/{song}', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'updateSong'])->name('songs.update');//=>
        Route::post('/songs/{song}/toggle-public', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'toggleSongPublic'])->name('songs.toggle-public');
        Route::delete('/songs/{song}', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'destroySong'])->name('songs.destroy');//=>

        // Albums routes
        Route::get('/albums', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'albums'])->name('albums');//=>
        Route::post('/albums', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'storeAlbum'])->name('albums.store');//=>
        Route::get('/albums/{album}', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'showAlbum'])->name('albums.show');//=>
        Route::match(['post', 'put', 'patch'], '/albums/{album}', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'updateAlbum'])->name('albums.update'); //=>
        Route::post('/albums/{album}/add-songs', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'addSongsToAlbum'])->name('albums.add-songs'); //=>
        Route::post('/albums/{album}/toggle-public', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'toggleAlbumPublic'])->name('albums.toggle-public');
        Route::delete('/albums/{album}', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'destroyAlbum'])->name('albums.destroy');

        // Followers route
        Route::get('/followers', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'followers'])->name('followers');

        // Earnings route
        Route::get('/earnings', [\App\Http\Controllers\Api\ArtistDashboardController::class, 'earnings'])->name('earnings');
    });








});

// Secure streaming route (no auth middleware, uses token validation)
Route::get('/stream/{token}', [\App\Http\Controllers\SecureStreamController::class, 'stream'])->name('api.secure.stream');

