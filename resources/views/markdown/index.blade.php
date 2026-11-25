---
title: {!! __('index.meta.title') !!}
description: {!! __('index.meta.description') !!}
locale: {{ app()->getLocale() }}
canonical: {{ url()->current() }}
---

# {!! __('index.meta.title') !!}

{!! __('index.meta.description') !!}

## 🏢 About A.V.C Institute
{!! __('index.about.heading') !!}

{!! __('index.about.p1') !!}
{!! __('index.about.p2') !!}

## 🛠️ Our Core Services
@foreach(__('index.services.items') as $service)
### {!! $service['title'] !!}
{!! $service['description'] !!}
[Service Details]({{ route('services.show', ['locale' => app()->getLocale(), 'slug' => $service['slug']]) }})
@endforeach

## 📍 Explore French Cities
We provide comprehensive guides for students and professionals moving to major French cities:
@foreach(config('site_structure.cities') as $city)
- [{{ ucfirst($city) }}]({{ route('cities.' . $city, ['locale' => app()->getLocale()]) }})
@endforeach

## 🎓 University Guides
Information on admission, Campus France, and student life for top institutions:
@foreach(config('site_structure.universities') as $uni)
- [{{ str_replace('-', ' ', ucfirst($uni)) }}]({{ route('universities.' . $uni, ['locale' => app()->getLocale()]) }})
@endforeach

## 📰 Latest Immigration News & Guides
@forelse($blogs as $blog)
@php($translation = $blog->getTranslation(app()->getLocale()))
@if($translation)
### {{ $translation->title }}
> {{ Str::limit(strip_tags($translation->body), 160) }}
[Read Full Article]({{ route('blog.show', ['locale' => app()->getLocale(), 'blog' => $translation->slug]) }})
@endif
@empty
No articles available at the moment.
@endforelse

## 📞 Get in Touch
- **Organization**: {{ config('seo.organization.name') }} ({{ config('seo.organization.legal_name') }})
- **Book a Consultation**: [{{ __('index.slider.slide1.button') }}]({{ route('consult', ['locale' => app()->getLocale()]) }})
- **Contact Us**: [Send a Message]({{ route('contact', ['locale' => app()->getLocale()]) }})
- **Support Email**: {{ config('seo.organization.email') }}
- **Phone**: {{ config('seo.organization.telephone_display') }}

@include('markdown.partials.footer')

