@extends('layouts.user-interface')

@section('title', $sermon->title . ' | Sermons & Messages')

@section('content')
    <div class="container py-4">
        <!-- Breadcrumb -->
        {{-- <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('sermons') }}">Sermons</a></li>
            @if ($sermon->series)
                <li class="breadcrumb-item"><a href="{{ route('series.show', $sermon->series->slug) }}">{{ $sermon->series->name }}</a></li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($sermon->title, 30) }}</li>
        </ol>
    </nav> --}}

        <!-- Main Card -->
        <div class="card shadow">
            <!-- Sermon Card -->
            <div class="card shadow-sm mb-4">
                <!-- Sermon Image -->
                @if ($sermon->thumbnail)
                    <img src="{{ $sermon->thumbnail }}" class="card-img-top" alt="{{ $sermon->title }}">
                @endif


                <!-- Header -->
                <div class="card-header bg-primary text-white">
                    <div class="row align-items-center">
                        <div class="col-md-9">
                            <h1 class="h4 mb-0"><i class="fas fa-bible me-2"></i>{{ $sermon->title }}</h1>
                            @if ($sermon->speaker)
                                <p class="mb-0 mt-2"><i class="fas fa-user me-2"></i>By {{ $sermon->speaker->name }}</p>
                            @endif
                        </div>
                        <div class="col-md-3 text-md-end">
                            @if ($sermon->is_featured)
                                <span class="badge bg-warning text-dark"><i class="fas fa-star me-1"></i>Featured</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="card-body">
                    <!-- Quick Info Row -->
                    <div class="row mb-4">
                        @if ($sermon->scripture)
                            <div class="col-md-4 mb-3">
                                <div class="card h-100 border-primary">
                                    <div class="card-body">
                                        <h6 class="card-title text-primary"><i class="fas fa-book me-2"></i>Scripture</h6>
                                        <p class="card-text fw-bold">{{ $sermon->scripture }}</p>
                                        @if ($sermon->scripture_text)
                                            <p class="card-text text-muted"><small>"{{ $sermon->scripture_text }}"</small>
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($sermon->preached_at)
                            <div class="col-md-4 mb-3">
                                <div class="card h-100 border-success">
                                    <div class="card-body">
                                        <h6 class="card-title text-success"><i class="fas fa-calendar-alt me-2"></i>Date
                                            Preached</h6>
                                        <p class="card-text fw-bold">
                                            {{ \Carbon\Carbon::parse($sermon->preached_at)->format('F j, Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- @if ($sermon->series)
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-info">
                        <div class="card-body">
                            <h6 class="card-title text-info"><i class="fas fa-layer-group me-2"></i>Series</h6>
                            <p class="card-text fw-bold">{{ $sermon->series->name }}</p>
                            <a href="{{ route('series.show', $sermon->series->slug) }}" class="btn btn-sm btn-outline-info">
                                View Series <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endif --}}
                    </div>

                    <!-- Media Section -->
                    <div class="mb-4">
                        <h3 class="h5 mb-3"><i class="fas fa-play-circle me-2"></i>Media</h3>

                        <!-- Audio Player -->
                        @if ($sermon->audio_file)
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0"><i class="fas fa-volume-up me-2"></i>Audio Sermon</h5>
                                </div>
                                <div class="card-body">
                                    <audio controls class="w-100">
                                        <source src="{{ Storage::url($sermon->audio_file) }}" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        @if ($sermon->duration)
                                            <small class="text-muted"><i
                                                    class="fas fa-clock me-1"></i>{{ $sermon->duration }}</small>
                                        @endif
                                        <a href="{{ Storage::url($sermon->audio_file) }}" download
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download me-1"></i>Download Audio
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Video Player -->
                        @if (!empty($sermon->video_url))
                            @php
                                $videoUrl = $sermon->video_url;
                                $embedUrl = null;

                                // YouTube watch URL
                                if (preg_match('/youtube\.com\/watch\?v=([^\&\?\/]+)/', $videoUrl, $matches)) {
                                    $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                                }
                                // YouTube short URL
                                elseif (preg_match('/youtu\.be\/([^\&\?\/]+)/', $videoUrl, $matches)) {
                                    $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                                }
                                // YouTube embed URL
                                elseif (preg_match('/youtube\.com\/embed\/([^\&\?\/]+)/', $videoUrl, $matches)) {
                                    $embedUrl = $videoUrl;
                                }
                                // Vimeo URL
                                elseif (preg_match('/vimeo\.com\/(\d+)/', $videoUrl, $matches)) {
                                    $embedUrl = 'https://player.vimeo.com/video/' . $matches[1];
                                }
                                // Fallback (already embeddable)
                                else {
                                    $embedUrl = $videoUrl;
                                }
                            @endphp

                            <div class="card shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-video me-2"></i>Video Sermon
                                    </h5>
                                </div>

                                <div class="card-body p-0">
                                    <div class="ratio ratio-16x9">
                                        <iframe src="{{ $embedUrl }}" width="560" height="315" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                                        </iframe>

                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>

                    <!-- Description -->
                    @if ($sermon->description)
                        <div class="mb-4">
                            <h3 class="h5 mb-3"><i class="fas fa-file-alt me-2"></i>Message Summary</h3>
                            <div class="card">
                                <div class="card-body">
                                    {!! $sermon->description !!}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Additional Resources -->
                    <div class="row">
                        @if ($sermon->notes_file)
                            <div class="col-md-6 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title"><i class="fas fa-file-pdf me-2"></i>Sermon Notes</h5>
                                        <p class="card-text">Download the accompanying sermon notes for personal study.</p>
                                        <a href="{{ Storage::url($sermon->notes_file) }}" download class="btn btn-primary">
                                            <i class="fas fa-download me-1"></i>Download Notes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Stats -->
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fas fa-chart-bar me-2"></i>Sermon Stats</h5>
                                    <div class="row text-center">
                                        <div class="col-4">
                                            <h3 class="text-primary">{{ $sermon->views ?? 0 }}</h3>
                                            <small>Views</small>
                                        </div>
                                        <div class="col-4">
                                            <h3 class="text-success">{{ $sermon->downloads ?? 0 }}</h3>
                                            <small>Downloads</small>
                                        </div>
                                        <div class="col-4">
                                            @if ($sermon->duration)
                                                <h3 class="text-info">{{ $sermon->duration }}</h3>
                                                <small>Duration</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if ($sermon->language)
                                <span class="badge bg-secondary me-2"><i
                                        class="fas fa-language me-1"></i>{{ $sermon->language }}</span>
                            @endif
                            @if ($sermon->type)
                                <span class="badge bg-info me-2"><i class="fas fa-tag me-1"></i>{{ $sermon->type }}</span>
                            @endif
                        </div>
                        <div>
                            <!-- Share buttons -->
                            <button class="btn btn-sm btn-outline-secondary me-2">
                                <i class="fas fa-share-alt me-1"></i>Share
                            </button>
                            <button class="btn btn-sm btn-outline-secondary">
                                <i class="far fa-bookmark me-1"></i>Save
                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </div>
        <!-- Comments Section -->
        <div class="mt-5">
            <h3 class="h4 mb-4"><i class="fas fa-comments me-2"></i>Comments</h3>

            <!-- Comment Form -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Add a Comment</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="John Doe" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="johndoe@example.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="comment" class="form-label">Comment <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="comment" name="comment" rows="4" required>Great sermon! Truly inspiring.</textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Your email will not be published. Required fields are marked
                                *</small>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i>Submit Comment
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Comments List -->
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-comment me-2"></i>Comments
                        <span class="badge bg-primary rounded-pill">3</span>
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Comment 1 -->
                    <div class="comment mb-4 pb-3 border-bottom">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;">
                                    J
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 fw-bold">John Doe</h6>
                                    <small class="text-muted">2 hours ago</small>
                                </div>
                                <p class="mb-1">Amazing sermon! Really touched my heart.</p>

                                <div class="reply mt-3 p-3 bg-light rounded">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-reply text-primary"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1 fw-bold">Church Response</h6>
                                            <p class="mb-0">Thank you for your kind words! God bless you.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Comment 2 -->
                    <div class="comment mb-4 pb-3 border-bottom">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;">
                                    A
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 fw-bold">Alice Smith</h6>
                                    <small class="text-muted">5 hours ago</small>
                                </div>
                                <p class="mb-1">Very uplifting message. Thank you!</p>
                            </div>
                        </div>
                    </div>

                    <!-- Comment 3 -->
                    <div class="comment mb-4 pb-3 border-bottom">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;">
                                    M
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 fw-bold">Michael Lee</h6>
                                    <small class="text-muted">1 day ago</small>
                                </div>
                                <p class="mb-1">Blessed by this sermon, truly inspiring!</p>
                            </div>
                        </div>
                    </div>

                    <!-- No More Comments -->
                    <div class="text-center py-4">
                        <i class="fas fa-comment-slash fa-2x text-muted mb-3"></i>
                        <p class="text-muted">End of comments.</p>
                    </div>
                </div>
            </div>
        </div>

    @endsection
