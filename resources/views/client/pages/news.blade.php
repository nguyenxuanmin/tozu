@extends('client.layouts.master-page')

@section('title', 'Tin tức')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Tin tức',
    ])

    <section class="section-space">
        <div class="wrap-content article-grid">
            @foreach ($articles as $article)
                @include('client.partials.article-card', ['article' => $article])
            @endforeach
        </div>
        @if ($articles->hasPages())
            <div class="catalog-pagination">
                {{ $articles->links('client.layouts.pagination') }}
            </div>
        @endif
    </section>
@endsection
