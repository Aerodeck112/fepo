<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TechnologyController;
use App\Support\Locales;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/health', [SeoController::class, 'health'])->name('health');
Route::get('/documente/{document}/{slug?}', [SeoController::class, 'document'])->whereNumber('document')->name('document.download');

// Form endpoints are shared by all languages; the form sends its language in _locale.
Route::post('/solicita-oferta', [QuoteController::class, 'store'])->middleware('throttle:20,10')->name('quote.store');
Route::post('/mesaj', [QuoteController::class, 'message'])->middleware('throttle:20,10')->name('message.store');
// Dezabonare din mesajele de prospectare: link semnat; GET arată confirmarea, POST execută (și „one-click”).
Route::get('/dezabonare/{message}', [\App\Http\Controllers\OptOutController::class, 'show'])->middleware(['module:prospecting', 'signed', 'throttle:30,1'])->whereNumber('message')->name('outreach.optout');
Route::post('/dezabonare/{message}', [\App\Http\Controllers\OptOutController::class, 'store'])->middleware(['module:prospecting', 'signed', 'throttle:30,1'])->whereNumber('message')->name('outreach.optout.store');

// Previzualizare internă a scenei 3D din hero — doar în modul de depanare.
if (config('app.debug')) {
    Route::view('/_dev/hero', 'dev.hero');
}

require __DIR__.'/admin.php';
require __DIR__.'/assistant.php';

// Public pages per language. Prefixed languages are registered first so "/de" never reaches the Romanian catch-all.
$locales = config('fepo.locales');
uksort($locales, fn ($a, $b) => ($a === Locales::default()) <=> ($b === Locales::default()));
foreach ($locales as $code => $l) {
    Route::middleware('locale:'.$code)->prefix($l['prefix'])->name($code === Locales::default() ? '' : $code.'.')->group(function () use ($l) {
        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('/'.$l['segments']['sent'], [QuoteController::class, 'sent'])->name('quote.sent');
        Route::get('/'.$l['segments']['technologies'].'/{slug}', [TechnologyController::class, 'show'])->where('slug', '[a-z0-9\-]+')->name('technology');
        Route::get('/'.$l['segments']['services'].'/{slug}', [PageController::class, 'service'])->where('slug', '[a-z0-9\-]+')->name('service');
        Route::get('/'.$l['segments']['projects'].'/{slug}', [PageController::class, 'project'])->where('slug', '[a-z0-9\-]+')->name('project');
        Route::get('/'.($l['segments']['lab'] ?? 'engineering-lab'), [\App\Http\Controllers\LabController::class, 'show'])->name('lab');
        // Paginile pot avea un nivel de subpagini (grup/fepo, resurse-tehnice/ghid).
        Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '[a-z0-9\-]+(?:/[a-z0-9\-]+)?')->name('page');
    });
}

Route::fallback([SeoController::class, 'fallback']);
