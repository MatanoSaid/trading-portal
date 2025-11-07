@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2>Market News</h2>
    </div>
    <div class="col-md-4 text-end">
        <form action="{{ route('news.refresh') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-arrow-clockwise"></i> Refresh News
            </button>
        </form>
    </div>
</div>

@if($news->count() > 0)
    <div class="row">
        @foreach($news as $item)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                @if($item->image_url)
                    <img src="{{ $item->image_url }}" class="card-img-top" alt="{{ $item->title }}" style="height: 200px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ Str::limit($item->title, 70) }}</h5>
                    <p class="card-text">{{ Str::limit($item->summary, 150) }}</p>
                </div>
                <div class="card-footer bg-transparent">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $item->source }} • {{ $item->published_at->diffForHumans() }}</small>
                        <a href="{{ $item->url }}" target="_blank" class="btn btn-sm btn-outline-primary">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    @if($news->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $news->links() }}
    </div>
    @endif
@else
    <div class="text-center py-5">
        <i class="bi bi-newspaper display-1 text-muted"></i>
        <p class="lead text-muted">No news available at the moment.</p>
        <form action="{{ route('news.refresh') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-arrow-clockwise"></i> Refresh News
            </button>
        </form>
    </div>
@endif
@endsection