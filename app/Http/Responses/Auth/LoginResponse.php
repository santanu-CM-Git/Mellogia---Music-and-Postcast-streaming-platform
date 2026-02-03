<?php

namespace App\Http\Responses\Auth;

use Filament\Facades\Filament;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        // After admin login, always redirect to admin dashboard
        $panel = Filament::getPanel('admin');
        return redirect()->to($panel->getUrl());
    }
}
