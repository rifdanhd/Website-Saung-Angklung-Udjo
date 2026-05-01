<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

// Frontend Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShowController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\BudayaController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\TicketB1G1Controller;
use App\Http\Controllers\PartnershipController;
use App\Http\Controllers\Admin\PromoAdminController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ShowController as AdminShowController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\PromoKlaimController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\BookingTicketController;
use App\Http\Controllers\Admin\BookingTicketController as AdminBookingTicketController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/partnership', [PartnershipController::class, 'index'])->name('partnership.index');
Route::post('/partnership', [PartnershipController::class, 'store'])->name('partnership.store');

Route::get('/tickets/buy', function () {
    $products = \App\Models\Product::all();
    return view('tickets.buy', compact('products'));
});
Route::get('/booking/seats', [BookingTicketController::class, 'getSeats']);

// ============================================================
// FRONTEND ROUTES — letakkan di luar grup admin
// ============================================================
Route::get('/book-now',  [BookingTicketController::class, 'index'])->name('booking.ticket.index');
Route::post('/book-now', [BookingTicketController::class, 'submit'])->name('booking.ticket.submit');


Route::get('/promo-ramadhan', [PromoController::class, 'index'])->name('promo.index');
Route::post('/promo-ramadhan', [PromoController::class, 'submit'])->name('promo.submit');

// Tiket Buy 1 Get 1

Route::controller(TicketB1G1Controller::class)->group(function () {
    Route::get('/tiket-b1g1', 'index')->name('tiket.b1g1.index');
    Route::post('/tiket-b1g1', 'store')->name('tiket.b1g1.store');
    Route::get('/tiket-b1g1/bayar/{orderCode}', 'payment')->name('tiket.b1g1.payment');
    Route::post('/tiket-b1g1/konfirmasi/{orderCode}', 'confirm')->name('tiket.b1g1.confirm');
    Route::get('/tiket-b1g1/sukses/{orderCode}', 'success')->name('tiket.b1g1.success');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');

// Language Switcher
Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('language.switch');

// Pertunjukan & Booking
Route::controller(ShowController::class)->group(function () {
    Route::get('/pertunjukan', 'index')->name('shows.index');
    Route::get('/pertunjukan/{show}', 'show')->name('shows.show');
});

Route::controller(BookingController::class)->group(function () {
    Route::get('/pertunjukan/{show}/booking', 'create')->name('bookings.create');
    Route::post('/pertunjukan/{show}/booking', 'store')->name('bookings.store');
    Route::get('/booking/sukses/{bookingCode}', 'success')->name('bookings.success');
});

// Produk & Artikel
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::post('/testimoni', [TestimonialController::class, 'store'])->name('testimonials.store');

// Static Pages
Route::get('/kebijakan-privasi', function () { return view('privacy-policy'); })->name('privacy-policy');
Route::get('/sejarah-angklung', function () { return view('heritage.angklung-history'); })->name('heritage.angklung');
Route::get('/experience/performances', function () { return view('experience.performances'); })->name('experience.performances');
Route::get('/heritage/angklung-unit', function () { return view('heritage.angklung-unit'); })->name('heritage.unit');
Route::get('/heritage/arumba', function () { return view('heritage.arumba'); })->name('heritage.arumba');
Route::get('/experience/souvenir-shop', function () { return view('experience.souvenir'); })->name('experience.souvenir');
Route::get('/experience/academy', function () { return view('experience.academy'); })->name('experience.academy');
Route::get('/heritage/cara-membuat-memainkan', function () { return view('heritage.angklung-craftsmanship'); })->name('heritage.craftsmanship');
Route::get('/experience/banguet', function () { return view('experience.banquet'); })->name('experience.banguet');
Route::get('/heritage/angklung-definition', function () { return view('heritage.angklung-definition'); })->name('heritage.angklung-definition');
Route::get('/heritage/history', function () { return view('heritage.history'); })->name('heritage.history');
Route::get('/heritage/vision-mission', function () { return view('heritage.vision-mission'); })->name('heritage.vision-mission');
Route::get('/heritage/achievements', function () { return view('heritage.achievements'); })->name('heritage.achievements');
Route::get('/heritage/jenis-angklung', function () { return view('heritage.jenis-angklung'); })->name('heritage.jenis-angklung');
Route::get('/Visitus/hotels', function () { return view('Visitus.hotel'); })->name('Visitus.hotel');
Route::get('/heritage/venue', function () { return view('heritage.venue'); })->name('heritage.venue');
Route::get('/Visitus/destinasi', function () { return view('Visitus.destinasi'); })->name('Visitus.destinasi');
Route::get('/experience/performancesoutdoor', function () { return view('experience.performancesoutdoor'); })->name('experience.performancesoutdoor');
Route::get('/Ramadhan', function () { return view('Ramadhan'); })->name('Ramadhan');

/*
|--------------------------------------------------------------------------
| Admin Routes (Auth Required)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {



Route::post('events/reorder', [EventController::class, 'reorder'])->name('events.reorder');
Route::resource('events', EventController::class);

  Route::prefix('promos')->name('promos.')->group(function () {

    Route::get('/', [PromoAdminController::class, 'index'])
        ->name('index');

    Route::get('/create', [PromoAdminController::class, 'create'])
        ->name('create');

    Route::get('/all-claims', [PromoAdminController::class, 'allClaims'])
        ->name('all-claims');

    Route::post('/', [PromoAdminController::class, 'store'])
        ->name('store');

    // Dynamic routes setelah static
    Route::get('/{promo}/edit', [PromoAdminController::class, 'edit'])
        ->name('edit');

    Route::put('/{promo}', [PromoAdminController::class, 'update'])
        ->name('update');

    Route::patch('/{promo}/toggle', [PromoAdminController::class, 'toggleActive'])
        ->name('toggle');

    Route::delete('/{promo}', [PromoAdminController::class, 'destroy'])
        ->name('destroy');

    Route::get('/{promo}/claims', [PromoAdminController::class, 'claims'])
        ->name('claims');

    Route::patch('/claims/{claim}/status', [PromoAdminController::class, 'updateClaimStatus'])
        ->name('claim.status');
});

    // ── BOOKING TICKETS ───────────────────────────────
    Route::get('booking-tickets/export-pdf',   [AdminBookingTicketController::class, 'exportPdf'])->name('booking.ticket.exportPdf');
    Route::delete('booking-tickets/bulk-destroy', [AdminBookingTicketController::class, 'bulkDestroy'])->name('booking.ticket.bulkDestroy');
    Route::post('booking-tickets/bulk-status', [AdminBookingTicketController::class, 'bulkUpdateStatus'])->name('booking.ticket.bulkUpdateStatus');
    Route::post('booking-tickets',             [AdminBookingTicketController::class, 'store'])->name('booking.ticket.store');
    Route::get('booking-tickets',              [AdminBookingTicketController::class, 'index'])->name('booking.ticket.index');
    Route::post('booking-tickets/{bookingTicket}/status', [AdminBookingTicketController::class, 'updateStatus'])->name('booking.ticket.updateStatus');
    Route::delete('booking-tickets/{bookingTicket}', [AdminBookingTicketController::class, 'destroy'])->name('booking.ticket.destroy');

    // ── DASHBOARD ─────────────────────────────────────
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // ── RESOURCES ─────────────────────────────────────
    Route::resource('shows', AdminShowController::class);
    Route::resource('gallery', AdminGalleryController::class);
    Route::resource('articles', AdminArticleController::class);
    Route::resource('products', AdminProductController::class);
    Route::post('products/{product}/delete-image', [AdminProductController::class, 'deleteImage'])->name('products.delete-image');

    // ── HERO CAROUSEL ─────────────────────────────────
    Route::prefix('hero')->name('hero.')->group(function () {
        Route::get('/',                    [HeroSlideController::class, 'index'])->name('index');
        Route::post('/',                   [HeroSlideController::class, 'store'])->name('store');
        Route::post('/{heroSlide}/toggle', [HeroSlideController::class, 'toggleActive'])->name('toggle');
        Route::post('/order',              [HeroSlideController::class, 'updateOrder'])->name('order');
        Route::delete('/{heroSlide}',      [HeroSlideController::class, 'destroy'])->name('destroy');
    });

    // ── BOOKINGS ──────────────────────────────────────
    Route::controller(AdminBookingController::class)->group(function () {
        Route::get('bookings',                     'index')->name('bookings.index');
        Route::patch('bookings/{booking}/confirm', 'confirm')->name('bookings.confirm');
        Route::patch('bookings/{booking}/cancel',  'cancel')->name('bookings.cancel');
    });

    // ── TESTIMONIALS ──────────────────────────────────
    Route::resource('testimonials', AdminTestimonialController::class);
    Route::patch('testimonials/{testimonial}/approve', [AdminTestimonialController::class, 'approve'])->name('testimonials.approve');

    // ── PROMO KLAIM RAMADHAN
   // Route::get('promo-klaim/export-pdf',              [PromoKlaimController::class, 'exportPdf'])->name('promo.exportPdf');
    //Route::get('promo-klaim',                         [PromoKlaimController::class, 'index'])->name('promo.index');
    //Route::delete('promo-klaim/{promoKlaim}',         [PromoKlaimController::class, 'destroy'])->name('promo.destroy');
    //Route::post('promo-klaim/{promoKlaim}/status',    [PromoKlaimController::class, 'updateStatus'])->name('promo.updateStatus');

}); // ← satu-satunya penutup admin group
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Sitemap
|--------------------------------------------------------------------------
*/
use App\Models\Product;
use App\Models\Article;

Route::get('/sitemap.xml', function () {
    $locales = ['id', 'en'];
    $content = '<?xml version="1.0" encoding="UTF-8"?>';
    $content .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    foreach ($locales as $lang) {
        $heritage   = ['heritage.history', 'heritage.vision-mission', 'heritage.angklung', 'heritage.jenis-angklung', 'heritage.craftsmanship'];
        $experience = ['experience.performances', 'experience.performancesoutdoor', 'heritage.achievements', 'experience.souvenir'];
        $visitus    = ['contact', 'heritage.venue', 'experience.banguet', 'Visitus.hotel'];
        $stories    = ['articles.index', 'gallery.index'];

       $allRoutes = array_merge(['home', 'promo.index', 'Ramadhan'], $heritage, $experience, $visitus, $stories);

        foreach ($allRoutes as $routeName) {
            try {
                $url = route($routeName, ['locale' => $lang]);
                $content .= '<url><loc>' . $url . '</loc><priority>' . ($routeName == 'home' ? '1.0' : '0.8') . '</priority></url>';
            } catch (\Exception $e) { continue; }
        }

        try {
            $articles = Article::orderBy('created_at', 'desc')->get();
            foreach ($articles as $article) {
                $content .= '<url><loc>' . route('articles.show', ['article' => $article->slug]) . '</loc><priority>0.7</priority></url>';
            }
            $products = Product::all();
            foreach ($products as $product) {
                $content .= '<url><loc>' . url($lang . '/produk/' . $product->slug) . '</loc><priority>0.7</priority></url>';
            }
        } catch (\Exception $e) { continue; }
    }

    $content .= '</urlset>';
    return response($content)->header('Content-Type', 'text/xml');
});
