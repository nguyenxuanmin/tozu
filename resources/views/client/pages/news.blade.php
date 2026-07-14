@extends('client.layouts.master-page')

@section('title', 'Tin tức')

@section('content')
    @include('client.partials.page-hero', [
        'title' => 'Tin tức',
        'description' => 'Danh mục bài viết và các nội dung tư vấn nổi bật.',
    ])

    <section class="section-space">
        <div class="wrap-content article-grid">
            @foreach ($articles as $article)
                @include('client.partials.article-card', ['article' => $article])
            @endforeach
        </div>
    </section>
@endsection
