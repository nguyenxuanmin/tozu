<article class="article-card">
    <a class="article-card__image" href="{{ route('client.article_detail', $article['slug']) }}">
        <img src="{{ asset(config('app.upload_url') . '/articles/' . basename($article['image'])) }}" alt="{{ $article['title'] }}">
    </a>
    <div class="article-card__body">
        <h3><a href="{{ route('client.article_detail', $article['slug']) }}">{{ $article['title'] }}</a></h3>
        <p>{{ $article['description'] }}</p>
    </div>
</article>
