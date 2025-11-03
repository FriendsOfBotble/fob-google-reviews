<?php

namespace FriendsOfBotble\GoogleReviews\Providers;

use Botble\Base\Facades\MetaBox;
use Botble\Ecommerce\Models\Product;
use Botble\Shortcode\Compilers\Shortcode;
use Botble\Shortcode\Facades\Shortcode as ShortcodeFacade;
use FriendsOfBotble\GoogleReviews\Models\GoogleReview;
use FriendsOfBotble\GoogleReviews\Services\GoogleReviewsService;
use Illuminate\Support\ServiceProvider;

class HookServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Add Google Reviews to product comment section
        add_filter(BASE_FILTER_PUBLIC_COMMENT_AREA, function ($html, $data) {
            $object = $data;

            if ($object instanceof Product && setting('google_reviews_show_on_product_page', true)) {
                $reviewsService = app(GoogleReviewsService::class);

                // Check if product has custom place ID
                $googleReview = GoogleReview::query()->where('product_id', $object->getKey())->first();
                $placeId = $googleReview && $googleReview->custom_place_id
                    ? $googleReview->custom_place_id
                    : null;

                $reviewData = $reviewsService->getReviews($placeId);

                return view('plugins/fob-google-reviews::product-reviews', ['data' => $reviewData])->render() . $html;
            }

            return $html;
        }, 160, 2);

        // Add Google Reviews widget to product edit page
        add_action(BASE_ACTION_META_BOXES, function ($context, $object): void {
            if (get_class($object) === Product::class && $context === 'advanced') {
                MetaBox::addMetaBox(
                    'google_reviews_box',
                    trans('plugins/fob-google-reviews::google-reviews.name'),
                    function () use ($object) {
                        $review = GoogleReview::query()->where('product_id', $object->getKey())->first();

                        return view('plugins/fob-google-reviews::google-review-fields', compact('review'));
                    },
                    get_class($object),
                    $context
                );
            }
        }, 40, 2);

        // Save Google Reviews settings for product
        add_action(BASE_ACTION_AFTER_CREATE_CONTENT, function ($type, $request, $object): void {
            if (get_class($object) === Product::class) {
                $this->saveGoogleReview($object, $request);
            }
        }, 40, 3);

        add_action(BASE_ACTION_AFTER_UPDATE_CONTENT, function ($type, $request, $object): void {
            if (get_class($object) === Product::class) {
                $this->saveGoogleReview($object, $request);
            }
        }, 40, 3);

        // Register shortcode
        if (class_exists(ShortcodeFacade::class)) {
            ShortcodeFacade::register(
                'google-reviews',
                trans('plugins/fob-google-reviews::google-reviews.shortcode_name'),
                trans('plugins/fob-google-reviews::google-reviews.shortcode_description'),
                [$this, 'googleReviewsShortcode']
            );

            ShortcodeFacade::setAdminConfig('google-reviews', [$this, 'googleReviewsShortcodeAdminConfig']);
        }
    }

    public function googleReviewsShortcode(Shortcode $shortcode): string
    {
        $reviewsService = app(GoogleReviewsService::class);
        $data = $reviewsService->getReviews();

        return view('plugins/fob-google-reviews::shortcode', compact('data', 'shortcode'))->render();
    }

    public function googleReviewsShortcodeAdminConfig(array $attributes = []): string
    {
        return view('plugins/fob-google-reviews::shortcode-admin-config', compact('attributes'))->render();
    }

    protected function saveGoogleReview($product, $request): void
    {
        GoogleReview::query()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'is_enabled' => $request->input('google_reviews_enabled', false),
                'custom_place_id' => $request->input('google_reviews_custom_place_id'),
            ]
        );
    }
}
