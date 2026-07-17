@extends('client.layouts.master-page')

@section('title', $article['title'])

@section('content')
    @include('client.partials.page-hero', [
        'title' => $article['title'],
    ])

    <section class="section-space">
        <div class="wrap-content article-detail-layout">
            <article class="article-detail rich-text">
                <header class="article-detail__header">
                    <h2>{{ $article['title'] }}</h2>
                    <p class="article-detail__meta">
                        <span>Ngày tạo: {{$article['created_at']->format('d/m/Y')}}</span>
                    </p>
                </header>
                {!! $article['content'] !!}
            </article>
            @if (count($relatedArticles))
                <aside class="related-news">
                    <h2>Bài viết liên quan</h2>
                    @foreach ($relatedArticles as $relatedArticle)
                        <a href="{{ route('client.article_detail', $relatedArticle['slug']) }}">{{ $relatedArticle['title'] }}</a>
                    @endforeach
                </aside>
            @endif
        </div>
    </section>
@endsection
