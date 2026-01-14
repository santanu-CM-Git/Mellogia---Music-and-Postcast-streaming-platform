# Google OAuth Setup Guide

To enable Google login in your Mellogia app, follow these steps:

## 1. Create Google OAuth Credentials

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable the **Google+ API** (or Google Identity Services)
4. Go to **Credentials** → **Create Credentials** → **OAuth client ID**
5. Choose **Web application**
6. Add authorized redirect URIs:
   - `http://localhost:8000/auth/google/callback` (for local development)
   - `https://yourdomain.com/auth/google/callback` (for production)
7. Copy your **Client ID** and **Client Secret**

## 2. Update Environment Variables

Add these to your `.env` file:

```env
GOOGLE_CLIENT_ID=your-google-client-id-here
GOOGLE_CLIENT_SECRET=your-google-client-secret-here
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

## 3. Test Google Login

1. Start your Laravel development server: `php artisan serve`
2. Visit `http://localhost:8000/login`
3. Click "Continue with Google"
4. Authorize the application
5. You should be redirected back and logged in

## Notes

- For production, update `GOOGLE_REDIRECT_URI` to your production domain
- Make sure your callback URL matches exactly what you configured in Google Console
- The redirect URI is automatically set in `config/services.php` if not specified in `.env`
