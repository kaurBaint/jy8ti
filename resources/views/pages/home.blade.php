@extends('layouts.app')

@section('title', 'JT8TI — Movement • Wellness • Longevity')

@section('content')
  @include('sections.hero')
  @include('sections.press-marquee')
  @include('sections.offerings')
  @include('sections.services-directory')
  @include('sections.schedule')
  @include('sections.dosha-hub')
  @include('sections.video-library')
  @include('sections.store')
  @include('sections.memberships')
  @include('sections.gift-cards')
  @include('sections.journal')
  @include('sections.testimonials-faq')
  @include('sections.newsletter')
@endsection

@push('scripts')
  <script>
    window.SANCTUARY_DATA = @json($sanctuaryData);
    window.SANCTUARY_ROUTES = {
      bookings: @json(route('bookings.store')),
      trials: @json(route('trials.store')),
      freebies: @json(route('freebies.store')),
      concierge: @json(route('concierge.store')),
      newsletter: @json(route('newsletter.store')),
      checkout: @json(route('checkout.store')),
    };
  </script>
@endpush
