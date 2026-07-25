<article class="project-card">
    <a class="project-card__image" href="{{ route('client.project_detail',$project['slug']) }}">
        <img src="{{ asset(config('app.upload_url') . '/projects/' . basename($project['image'])) }}" alt="{{ $project['title'] }}">
    </a>
    <div class="project-card__body">
        <p class="project-card__eyebrow">Dự án</p>
        <h3>{{$project['title']}}</h3>
        <p>{{$project['description']}}</p>
        <a class="project-card__link" href="{{ route('client.project_detail',$project['slug']) }}">Xem chi tiết <i class="bi bi-arrow-right"></i></a>
    </div>
</article>
