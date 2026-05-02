@php
    $averageRating = $reviewable->reviews->avg('rating') ?: (float) ($reviewable->rating ?? 0);
    $reviewsCount = $reviewable->reviews->count();
    $isReviewerAuthenticated = auth('customer')->check() || auth('web')->check();
@endphp

<div class="bg-white rounded-4 shadow-sm border-0 p-4 p-lg-5 mb-4" style="box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 8px 24px rgba(0,0,0,0.04) !important;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h2 class="h4 mb-1 fw-bold">{{ $headline ?? 'Ratings & Reviews' }}</h2>
            <p class="text-muted mb-0 small">Verified feedback from real clients</p>
        </div>
        <div class="d-flex align-items-center gap-3 bg-light rounded-3 px-3 py-2">
            <div class="d-flex align-items-center gap-1 text-warning">
                @for($i = 1; $i <= 5; $i++)
                    <svg width="18" height="18" fill="{{ $i <= round($averageRating) ? '#f59e0b' : '#e5e7eb' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                @endfor
            </div>
            <div class="text-end">
                <div class="fw-bold h5 mb-0">{{ number_format((float) $averageRating, 1) }} <span class="text-muted fw-normal small">/ 5</span></div>
                <div class="text-muted small">{{ $reviewsCount }} {{ \Illuminate\Support\Str::plural('review', $reviewsCount) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            @if($isReviewerAuthenticated)
                <form method="post" action="{{ route('marketplace.reviews.store', ['type' => $reviewType, 'id' => $reviewable->id]) }}" class="border-0 rounded-4 p-4" style="background: #f8f9fa;">
                    @csrf
                    <h5 class="fw-bold mb-3">Write a review</h5>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Your rating</label>
                        <div class="star-rating-input d-flex gap-2 flex-row-reverse justify-content-end">
                            @foreach([5, 4, 3, 2, 1] as $ratingValue)
                                <input type="radio" name="rating" id="star{{ $ratingValue }}" value="{{ $ratingValue }}" class="d-none" required>
                                <label for="star{{ $ratingValue }}" class="cursor-pointer" style="cursor: pointer;">
                                    <svg width="32" height="32" fill="#e5e7eb" class="star-icon" data-value="{{ $ratingValue }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Your review</label>
                        <textarea name="comment" class="form-control border-0" rows="4" placeholder="Share your experience with quality, communication, and professionalism..." style="background: #fff;"></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary w-100">Submit Review</button>
                </form>
                <style>
                    .star-rating-input label:hover svg,
                    .star-rating-input label:hover ~ label svg { fill: #f59e0b !important; }
                    .star-rating-input input:checked ~ label svg { fill: #f59e0b !important; }
                </style>
            @else
                <div class="border-0 rounded-4 p-4 text-center" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <div class="mb-3">
                        <svg width="48" height="48" fill="#adb5bd" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="fw-semibold mb-2">Sign in to leave a review</div>
                    <p class="text-muted small mb-3">Share your experience and help others make informed decisions.</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('customer.login', ['redirect_to' => url()->current()]) }}" class="btn btn--primary btn-sm">Sign In</a>
                        <a href="{{ route('customer.register', ['redirect_to' => url()->current()]) }}" class="btn btn-outline-secondary btn-sm">Create Account</a>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-lg-7">
            <div class="reviews-list" style="max-height: 600px; overflow-y: auto;">
                @forelse($reviewable->reviews as $review)
                    <div class="d-flex gap-3 mb-4 pb-4 border-bottom">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width:48px; height:48px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); font-size: 14px;">
                                {{ strtoupper(substr($review->customer->f_name ?? 'C', 0, 1)) }}
                            </div>
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                                <div>
                                    <div class="fw-semibold">{{ trim(($review->customer->f_name ?? '') . ' ' . ($review->customer->l_name ?? '')) ?: 'Customer' }}</div>
                                    <div class="small text-muted">{{ optional($review->created_at)->format('M d, Y') }}</div>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg width="14" height="14" fill="{{ $i <= $review->rating ? '#f59e0b' : '#e5e7eb' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-muted mb-0 small" style="line-height: 1.6;">{{ $review->comment ?: 'No written feedback provided.' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <svg width="64" height="64" fill="#dee2e6" viewBox="0 0 20 20" class="mb-3"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                        <div class="fw-semibold">No reviews yet</div>
                        <div class="small">Be the first to share your experience</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
