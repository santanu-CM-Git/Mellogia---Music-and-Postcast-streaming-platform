<?php

use App\Http\Controllers\ArtistController;
use App\Http\Controllers\ArtistDashboardController;
use App\Http\Controllers\ArtistProfileController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Frontend\PlaylistController as FrontendPlaylistController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\PodcastController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\SongUploadController;
use App\Http\Controllers\AlbumUploadController;
use App\Http\Controllers\PodcastUploadController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;


Route::get('/search', [\App\Http\Controllers\SearchController::class, 'search'])->name('search');
Route::get('/artists', [ArtistController::class, 'index'])->name('artists.index');
// Artist details route (slug-based, supports both frontend and backend)
Route::get('/artists/{slug}', [ArtistController::class, 'show'])->name('artists.show');
Route::get('/albums', [\App\Http\Controllers\AlbumController::class, 'index'])->name('albums.index');
Route::get('/albums/liked', [\App\Http\Controllers\AlbumController::class, 'liked'])->name('albums.liked');
Route::get('/albums/{id}/{slug}', [\App\Http\Controllers\AlbumController::class, 'show'])->name('albums.show');
Route::get('/playlists', [PlaylistController::class, 'index'])->name('playlists.index');
Route::get('/playlists/{playlist}', [FrontendPlaylistController::class, 'show'])->name('playlists.show');
Route::get('/playlists/shared/{token}', [FrontendPlaylistController::class, 'shared'])->name('playlists.shared');
Route::get('/songs', [SongController::class, 'index'])->name('songs.index');
Route::get('/songs/liked', [SongController::class, 'liked'])->name('songs.liked');
Route::get('/songs/{song}/shared', [FrontendPlaylistController::class, 'sharedSong'])->name('songs.shared');
Route::get('/songs/{id}/{slug?}', [SongController::class, 'show'])->name('songs.show');
Route::get('/podcasts', [PodcastController::class, 'index'])->name('podcasts.index');
Route::get('/podcasts/liked', [PodcastController::class, 'liked'])->name('podcasts.liked');
Route::get('/podcasts/{id}', [PodcastController::class, 'show'])->name('podcasts.show');
Route::get('/playlists/public/{playlist}', [PlaylistController::class, 'show'])->name('playlists.public-show');

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'sendOtp'])->name('login.send-otp');
Route::get('/login/otp', [LoginController::class, 'showOtpForm'])->name('login.otp');
Route::post('/login/verify-otp', [LoginController::class, 'verifyOtp'])->name('login.verify-otp');
Route::get('/login/resend-otp', [LoginController::class, 'resendOtp'])->name('login.resend-otp');
Route::post('/login/create-session', [LoginController::class, 'createWebSession'])->name('login.create-session');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
// Route::post('/register/step1', [RegisterController::class, 'step1'])->name('register.step1');
// Route::get('/register/email', [RegisterController::class, 'showStep2'])->name('register.step2');
// Route::post('/register/email', [RegisterController::class, 'step2'])->name('register.step2');
// Route::get('/register/otp', [RegisterController::class, 'showOtpForm'])->name('register.otp');
// Route::post('/register/verify-otp', [RegisterController::class, 'verifyOtp'])->name('register.verify-otp');
// Route::get('/register/resend-otp', [RegisterController::class, 'resendOtp'])->name('register.resend-otp');
Route::post('/register', [RegisterController::class, 'register']);

// Google OAuth routes
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');

// Onboarding routes (must be authenticated)
// Route::middleware('auth')->group(function () {
//     Route::get('/onboarding', [\App\Http\Controllers\OnboardingController::class, 'show'])->name('onboarding.show');
//     Route::post('/onboarding', [\App\Http\Controllers\OnboardingController::class, 'store'])->name('onboarding.store');
// });

// Stripe webhook (must be outside auth middleware)
Route::post('/stripe/webhook', [\App\Http\Controllers\StripeWebhookController::class, 'handleWebhook'])->name('stripe.webhook');

// Invoice (public – anyone with the link can view)
Route::get('/invoice/{payment}', [\App\Http\Controllers\InvoiceController::class, 'show'])->name('invoice.show');

// Protected routes - Home page requires authentication
Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/genre', [\App\Http\Controllers\GenreController::class, 'show'])->name('genre.show');
    Route::post('/genre', [\App\Http\Controllers\GenreController::class, 'store'])->name('genre.store');
    Route::get('/language', [\App\Http\Controllers\LanguageController::class, 'show'])->name('language.show');
    Route::post('/language', [\App\Http\Controllers\LanguageController::class, 'store'])->name('language.store');
    Route::get('/artist', [\App\Http\Controllers\ArtistSelectionController::class, 'show'])->name('artist.show');
    Route::post('/artist', [\App\Http\Controllers\ArtistSelectionController::class, 'store'])->name('artist.store');
});

// Song play route - public access (no auth required, subscription checks removed)
Route::get('/songs/{song}/play', [SongController::class, 'play'])->name('songs.play');
Route::get('/songs/{song}/stream-token', [\App\Http\Controllers\SecureStreamController::class, 'generateToken'])->name('songs.stream-token');

// Protected routes with onboarding requirement
Route::middleware(['auth', 'onboarding'])->group(function () {
    // Artist follow/unfollow routes
    Route::post('/artists/{artist}/follow', [ArtistController::class, 'follow'])->name('artists.follow');
    Route::post('/artists/{artist}/unfollow', [ArtistController::class, 'unfollow'])->name('artists.unfollow');

    // Song like/unlike routes
    Route::post('/songs/{song}/like', [SongController::class, 'like'])->name('songs.like');
    Route::post('/songs/{song}/unlike', [SongController::class, 'unlike'])->name('songs.unlike');
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('/subscriptions/{subscription}/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscriptions.subscribe');
    Route::get('/my-subscription', [SubscriptionController::class, 'mySubscription'])->name('subscriptions.my');

    // Stripe payment routes
    Route::post('/stripe/create-payment-intent/{subscription}', [\App\Http\Controllers\StripeController::class, 'createPaymentIntent'])->name('stripe.create-payment-intent');
    Route::post('/stripe/confirm-payment', [\App\Http\Controllers\StripeController::class, 'confirmPayment'])->name('stripe.confirm-payment');

    // Artist profile routes
    Route::get('/artist-profile/create', [ArtistProfileController::class, 'create'])->name('artist-profile.create');
    Route::post('/artist-profile', [ArtistProfileController::class, 'store'])->name('artist-profile.store');
    Route::get('/artist-profile', [ArtistProfileController::class, 'show'])->name('artist-profile.show');
    Route::get('/artist-profile/edit', [ArtistProfileController::class, 'edit'])->name('artist-profile.edit');
    Route::put('/artist-profile', [ArtistProfileController::class, 'update'])->name('artist-profile.update');

    // User profile routes
    Route::get('/my-profile', [\App\Http\Controllers\UserProfileController::class, 'show'])->name('my-profile.show');
    Route::get('/my-profile/edit', [\App\Http\Controllers\UserProfileController::class, 'edit'])->name('my-profile.edit');
    Route::put('/my-profile', [\App\Http\Controllers\UserProfileController::class, 'update'])->name('my-profile.update');

    // Playlist management routes
    Route::get('/my-playlists', [FrontendPlaylistController::class, 'myPlaylists'])->name('playlists.my');
    Route::get('/playlists/create', [FrontendPlaylistController::class, 'create'])->name('playlists.create');
    Route::post('/playlists', [FrontendPlaylistController::class, 'store'])->name('playlists.store');
    Route::get('/playlists/{playlist}/edit', [FrontendPlaylistController::class, 'edit'])->name('playlists.edit');
    Route::put('/playlists/{playlist}', [FrontendPlaylistController::class, 'update'])->name('playlists.update');
    Route::delete('/playlists/{playlist}', [FrontendPlaylistController::class, 'destroy'])->name('playlists.destroy');
    Route::post('/playlists/{playlist}/add-song', [FrontendPlaylistController::class, 'addSong'])->name('playlists.add-song');
    Route::delete('/playlists/{playlist}/songs/{song}', [FrontendPlaylistController::class, 'removeSong'])->name('playlists.remove-song');
    Route::post('/playlists/{playlist}/save', [FrontendPlaylistController::class, 'savePlaylist'])->name('playlists.save');
    Route::post('/playlists/{playlist}/unsave', [FrontendPlaylistController::class, 'unsavePlaylist'])->name('playlists.unsave');
    Route::post('/playlists/{playlist}/share', [FrontendPlaylistController::class, 'share'])->name('playlists.share');
    Route::post('/playlists/{playlist}/toggle-public', [FrontendPlaylistController::class, 'togglePublic'])->name('playlists.toggle-public');
    Route::post('/songs/{song}/share', [FrontendPlaylistController::class, 'shareSong'])->name('songs.share');
});

// Public routes
Route::prefix('artist')->name('artist.')->group(function () {
    Route::get('/account-application', [ArtistProfileController::class, 'showApplication'])->name('account-application');
    Route::get('/pending-status', [ArtistProfileController::class, 'showPendingStatus'])->name('pending-status');
});

// Artist Dashboard routes (separate from onboarding requirement)
Route::middleware(['auth', 'artist'])->group(function () {
    Route::prefix('artist-dashboard')->name('artist-dashboard.')->group(function () {
        Route::get('/', [ArtistDashboardController::class, 'index'])->name('index');

        // Songs routes
        Route::get('/songs', [ArtistDashboardController::class, 'songs'])->name('songs');
        Route::get('/songs/create', [ArtistDashboardController::class, 'createSong'])->name('songs.create');
        Route::post('/songs', [ArtistDashboardController::class, 'storeSong'])->name('songs.store');
        Route::get('/songs/{song}/edit', [ArtistDashboardController::class, 'editSong'])->name('songs.edit');
        Route::put('/songs/{song}', [ArtistDashboardController::class, 'updateSong'])->name('songs.update');
        Route::post('/songs/{song}/toggle-public', [ArtistDashboardController::class, 'toggleSongPublic'])->name('songs.toggle-public');
        Route::delete('/songs/{song}', [ArtistDashboardController::class, 'destroySong'])->name('songs.destroy');

        // Albums routes
        Route::get('/albums', [ArtistDashboardController::class, 'albums'])->name('albums');
        Route::get('/albums/create', [ArtistDashboardController::class, 'createAlbum'])->name('albums.create');
        Route::post('/albums', [ArtistDashboardController::class, 'storeAlbum'])->name('albums.store');
        Route::get('/albums/{album}/edit', [ArtistDashboardController::class, 'editAlbum'])->name('albums.edit');
        Route::put('/albums/{album}', [ArtistDashboardController::class, 'updateAlbum'])->name('albums.update');
        Route::post('/albums/{album}/toggle-public', [ArtistDashboardController::class, 'toggleAlbumPublic'])->name('albums.toggle-public');
        Route::delete('/albums/{album}', [ArtistDashboardController::class, 'destroyAlbum'])->name('albums.destroy');
        Route::delete('/albums/{album}/songs/{song}/unlink', [ArtistDashboardController::class, 'unlinkSongFromAlbum'])->name('albums.unlink-song');
        Route::post('/albums/{album}/songs/add', [ArtistDashboardController::class, 'addSongToAlbum'])->name('albums.add-song');

        // Multi-step Song Upload routes
        Route::get('/upload-song', [SongUploadController::class, 'step1'])->name('upload-song.step1');
        Route::post('/upload-song/step1', [SongUploadController::class, 'storeStep1'])->name('upload-song.store-step1');
        Route::get('/upload-song/step2', [SongUploadController::class, 'step2'])->name('upload-song.step2');
        Route::post('/upload-song/step2', [SongUploadController::class, 'storeStep2'])->name('upload-song.store-step2');
        Route::get('/upload-song/step3', [SongUploadController::class, 'step3'])->name('upload-song.step3');
        Route::post('/upload-song/submit', [SongUploadController::class, 'submitSong'])->name('upload-song.submit');
        Route::get('/upload-song/step4/{song}', [SongUploadController::class, 'step4'])->name('upload-song.step4');
        Route::get('/upload-song/cancel', [SongUploadController::class, 'cancelUpload'])->name('upload-song.cancel');

        // Multi-step Album Upload routes
        Route::get('/upload-album', [AlbumUploadController::class, 'step1'])->name('upload-album.step1');
        Route::post('/upload-album/step1', [AlbumUploadController::class, 'storeStep1'])->name('upload-album.store-step1');
        Route::get('/upload-album/step2', [AlbumUploadController::class, 'step2'])->name('upload-album.step2');
        Route::post('/upload-album/step2', [AlbumUploadController::class, 'storeStep2'])->name('upload-album.store-step2');
        Route::get('/upload-album/step3', [AlbumUploadController::class, 'step3'])->name('upload-album.step3');
        Route::post('/upload-album/step3', [AlbumUploadController::class, 'storeStep3'])->name('upload-album.store-step3');
        Route::get('/upload-album/step4', [AlbumUploadController::class, 'step4'])->name('upload-album.step4');
        Route::post('/upload-album/submit', [AlbumUploadController::class, 'submitAlbum'])->name('upload-album.submit');
        Route::get('/upload-album/step5/{album}', [AlbumUploadController::class, 'step5'])->name('upload-album.step5');
        Route::get('/upload-album/cancel', [AlbumUploadController::class, 'cancelUpload'])->name('upload-album.cancel');

        // Multi-step Podcast Upload routes
        Route::get('/upload-podcast', [PodcastUploadController::class, 'step1'])->name('upload-podcast.step1');
        Route::post('/upload-podcast/step1', [PodcastUploadController::class, 'storeStep1'])->name('upload-podcast.store-step1');
        Route::get('/upload-podcast/step2', [PodcastUploadController::class, 'step2'])->name('upload-podcast.step2');
        Route::post('/upload-podcast/step2', [PodcastUploadController::class, 'storeStep2'])->name('upload-podcast.store-step2');
        Route::get('/upload-podcast/step3', [PodcastUploadController::class, 'step3'])->name('upload-podcast.step3');
        Route::post('/upload-podcast/step3', [PodcastUploadController::class, 'storeStep3'])->name('upload-podcast.store-step3');
        Route::get('/upload-podcast/step4', [PodcastUploadController::class, 'step4'])->name('upload-podcast.step4');
        Route::post('/upload-podcast/submit', [PodcastUploadController::class, 'submitPodcast'])->name('upload-podcast.submit');
        Route::get('/upload-podcast/step5/{podcast}', [PodcastUploadController::class, 'step5'])->name('upload-podcast.step5');
        Route::get('/upload-podcast/cancel', [PodcastUploadController::class, 'cancelUpload'])->name('upload-podcast.cancel');

        // Podcasts routes
        Route::get('/podcasts', [ArtistDashboardController::class, 'podcasts'])->name('podcasts');
        Route::get('/podcasts/{podcast}/edit', [ArtistDashboardController::class, 'editPodcast'])->name('podcasts.edit');
        Route::put('/podcasts/{podcast}', [ArtistDashboardController::class, 'updatePodcast'])->name('podcasts.update');
        Route::post('/podcasts/{podcast}/toggle-public', [ArtistDashboardController::class, 'togglePodcastPublic'])->name('podcasts.toggle-public');

        // Earnings
        Route::get('/earnings', [ArtistDashboardController::class, 'earnings'])->name('earnings');
    });
});

// Secure streaming routes (no auth middleware, uses token validation)
Route::get('/stream/{token}', [\App\Http\Controllers\SecureStreamController::class, 'stream'])->name('secure.stream');
Route::get('/stream/{token}/segment/{dir}/{segment}', [\App\Http\Controllers\SecureStreamController::class, 'streamSegment'])->name('secure.stream-segment');



