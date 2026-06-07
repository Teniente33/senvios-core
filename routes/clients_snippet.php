use App\Http\Controllers\ClientController;

Route::middleware(['auth'])->group(function () {
    Route::resource('clients', ClientController::class);
});
