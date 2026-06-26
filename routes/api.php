
<?php



use App\Http\Controllers\Api\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContactController;

Route::apiResource('posts', PostController::class);


Route::post('contact', [ContactController::class, 'store']);
Route::post('/contact/submit', [ContactController::class, 'store2'])->name('contact.submit');


use App\Http\Controllers\SubscriptionController;

// This will map directly to the endpoint: /api/subscribe
Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('api.subscription.store');


use App\Models\Subscription;

Route::get('/subscriptions', function () {
    // Fetch all subscriptions from the database
    $subscriptions = Subscription::all();

    // Return the JSON response directly
    return response()->json([
        'success' => true,
        'data' => $subscriptions
    ], 200);
});



// Define the Delete Route using a Closure
Route::delete('/subscriptions/{id}', function ($id) {
    // 1. Find the subscription or fail if not found
    $subscription = Subscription::findOrFail($id);

    // 2. Perform the delete
    $subscription->delete();

    // 3. Return a response (or redirect)
    return back()->with('success', 'Subscription deleted successfully!');
})->name('subscriptions.destroy');
