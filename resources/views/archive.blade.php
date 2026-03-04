@extends('layouts.app')

@section('title', 'Archive ' . $year . ' // XII PPLG 2')

@section('content')
    <div class="archive-detail-page">
        <!-- Back Button -->
        <a href="{{ url('/#library') }}" class="back-btn">
            <span class="back-arrow">←</span> BACK TO LIBRARY
        </a>

        <div class="archive-detail-header">
            <span class="hall-label">MEMORIES OF {{ $year }}</span>
            <h1 class="archive-detail-title">THE ARCHIVE OF {{ $year }}</h1>
            <p class="archive-detail-desc">A collection of moments etched in the digital parchment of our journey.</p>
        </div>

        <!-- Add Memory Form -->
        <div class="container upload-section">
            <button class="toggle-upload-btn" onclick="document.querySelector('.upload-form-wrap').classList.toggle('active')">
                + ADD NEW MEMORY
            </button>
            <div class="upload-form-wrap">
                <form action="{{ route('archive.upload') }}" method="POST" enctype="multipart/form-data" class="magical-form">
                    @csrf
                    <input type="hidden" name="year" value="{{ $year }}">
                    <div class="form-group">
                        <input type="text" name="caption" placeholder="Caption your memory..." required>
                    </div>
                    <div class="form-group">
                        <label for="image-input" class="file-label">CHOOSE PARCHMENT (IMAGE)</label>
                        <input type="file" id="image-input" name="image" accept="image/*" required>
                    </div>
                    <button type="submit" class="hall-enter-btn">ARCHIVE IT</button>
                </form>
            </div>
        </div>

        <!-- Photo Grid -->
        <div class="container photo-gallery">
            <div class="photo-grid">
                @forelse($memories as $memory)
                    <div class="photo-item">
                        <img src="{{ asset($memory->image_path) }}" alt="Memory" class="gallery-img">
                        <div class="photo-caption">{{ $memory->caption }}</div>
                    </div>
                @empty
                    <!-- Placeholder if empty -->
                    <div class="photo-item placeholder">
                        <div class="placeholder-content">
                            <span>EMPTY ARCHIVE</span>
                            <p>No memories have been etched for this year yet.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        .upload-section {
            margin-bottom: 5rem;
        }

        .toggle-upload-btn {
            background: none;
            border: 1px dashed var(--gold-dim);
            color: var(--gold-dim);
            padding: 1rem 2rem;
            font-family: var(--font-sans);
            letter-spacing: 3px;
            font-size: 0.7rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .toggle-upload-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .upload-form-wrap {
            max-height: 0;
            overflow: hidden;
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            opacity: 0;
        }

        .upload-form-wrap.active {
            max-height: 500px;
            opacity: 1;
            margin-top: 2rem;
            padding: 2rem;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.02);
        }

        .magical-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            max-width: 400px;
        }

        .magical-form input[type="text"] {
            background: none;
            border: none;
            border-bottom: 1px solid var(--border);
            color: #fff;
            padding: 1rem 0;
            font-family: var(--font-serif);
            font-size: 1.1rem;
            width: 100%;
        }

        .magical-form input[type="text"]:focus {
            outline: none;
            border-bottom-color: var(--gold);
        }

        .file-label {
            display: block;
            font-family: var(--font-sans);
            font-size: 0.6rem;
            letter-spacing: 2px;
            color: var(--gold-dim);
            margin-bottom: 0.5rem;
        }

        .photo-item.placeholder {
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            border: 1px dashed var(--border);
            background: none;
        }

        .placeholder-content span {
            font-family: var(--font-heading);
            color: var(--gold-dim);
            letter-spacing: 5px;
            display: block;
            margin-bottom: 1rem;
        }

        .placeholder-content p {
            font-family: var(--font-serif);
            font-style: italic;
            color: rgba(255,255,255,0.2);
            font-size: 0.9rem;
        }
        .archive-detail-page {
            padding: 180px 5% 100px;
            background: var(--bg);
            min-height: 100vh;
            position: relative;
        }

        .back-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 1.5rem;
            color: var(--gold);
            text-decoration: none;
            font-family: var(--font-sans);
            font-size: 0.7rem;
            letter-spacing: 5px;
            margin-bottom: 6rem;
            padding: 1rem 2rem;
            border: 1px solid var(--border);
            background: rgba(197, 160, 89, 0.05);
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 100;
        }

        .back-btn:hover {
            color: #000;
            background: var(--gold);
            border-color: var(--gold);
            transform: translateX(10px);
            box-shadow: 0 0 30px rgba(197, 160, 89, 0.3);
        }

        .archive-detail-header {
            margin-bottom: 8rem;
        }

        .archive-detail-title {
            font-family: var(--font-heading);
            font-size: 5rem;
            color: #fff;
            letter-spacing: -2px;
            margin-bottom: 1.5rem;
        }

        .archive-detail-desc {
            font-family: var(--font-serif);
            font-style: italic;
            color: var(--text-secondary);
            font-size: 1.4rem;
            max-width: 600px;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 3rem;
        }

        .photo-item {
            position: relative;
            aspect-ratio: 16/10;
            overflow: hidden;
            border: 1px solid var(--border);
            background: #000;
        }

        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(1) brightness(0.6);
            transition: 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .photo-item:hover .gallery-img {
            filter: grayscale(0) brightness(1);
            transform: scale(1.1);
        }

        .photo-caption {
            position: absolute;
            bottom: 2rem;
            left: 2rem;
            right: 2rem;
            font-family: var(--font-sans);
            color: #fff;
            font-size: 0.7rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            opacity: 0;
            transform: translateY(10px);
            transition: 0.5s;
        }

        .photo-item:hover .photo-caption {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .archive-detail-title { font-size: 3rem; }
            .photo-grid { grid-template-columns: 1fr; }
        }
    </style>
    <!-- Magical Modal for Gallery -->
    <div id="gallery-modal" class="modal-overlay">
        <div class="modal-container gallery-modal-container">
            <button class="modal-close" onclick="closeGalleryModal()">&times;</button>
            <div class="modal-content gallery-modal-content">
                <div class="modal-full-img">
                    <img id="modal-gallery-img" src="" alt="">
                    <div id="modal-gallery-caption" class="gallery-modal-caption"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const galleryModal = document.getElementById('gallery-modal');
        const modalGalleryImg = document.getElementById('modal-gallery-img');
        const modalGalleryCaption = document.getElementById('modal-gallery-caption');

        document.querySelectorAll('.photo-item:not(.placeholder)').forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('.gallery-img').src;
                const caption = item.querySelector('.photo-caption').innerText;

                modalGalleryImg.src = img;
                modalGalleryCaption.innerText = caption;

                galleryModal.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            });
        });

        function closeGalleryModal() {
            galleryModal.classList.remove('is-open');
            document.body.style.overflow = 'auto';
        }

        galleryModal.addEventListener('click', (e) => {
            if (e.target === galleryModal) closeGalleryModal();
        });
    </script>
@endsection
