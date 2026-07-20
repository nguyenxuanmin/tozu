@extends('client.layouts.master-page')

@section('title', $policy['title'])

@section('content')
    @include('client.partials.page-hero', [
        'title' => $policy['title'],
    ])

    <section class="section-space">
        <div class="wrap-content">
            <article class="article-detail rich-text">
                <header class="article-detail__header">
                    <h2>{{ $policy['title'] }}</h2>
                </header>
                {!! $policy['content'] !!}
            </article>
        </div>
    </section>
@endsection
