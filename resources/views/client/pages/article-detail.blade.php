@extends('client.layouts.master-page')

@section('title', $article['title'])

@section('content')
    @include('client.partials.page-hero', [
        'title' => $article['title'],
        'description' => $article['date'],
    ])

    <section class="section-space">
        <div class="wrap-content article-detail-layout">
            <article class="article-detail rich-text">
                <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}">
                {!! $article['content'] !!}
            </article>
            <aside class="related-news">
                <h2>Bài viết liên quan</h2>
                @foreach ($relatedArticles as $relatedArticle)
                    <a href="{{ route('client.article_detail', $relatedArticle['slug']) }}">{{ $relatedArticle['title'] }}</a>
                @endforeach
            </aside>
        </div>
    </section>
@endsection
