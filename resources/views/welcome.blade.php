@extends('layouts.app')

@section('title', 'XII PPLG 2 // HOGWARTS 2026')

@section('content')
    <!-- The Great Hall Immersive Layer -->
    <div class="great-hall-layer">
        <div class="hall-parallax-bg"></div>
        <div class="hall-vignette"></div>
        <div class="magical-dust" id="magic-dust"></div>
        
        <div class="hall-entrance">
            <div class="entrance-content">
                <span class="hall-label">XII PPLG 2 // ARCHIVE</span>
                <h2 class="hall-title">THE GREAT HALL</h2>
                <p class="hall-desc">Step into the tapestry of magic and logic where memories are etched in gold.</p>
                <button class="hall-enter-btn" onclick="scrollToHall()">ENTER PROTOCOL</button>
            </div>
        </div>
    </div>

    <section class="hero" id="main-hall">
        <h1 class="hero-title">XII PPLG 2</h1>
        <div class="hero-subtitle">The Archive of 2026</div>
    </section>

    <div class="container" id="graduates">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="font-family: var(--font-heading); color: var(--gold); font-size: 1.5rem;">STUDENTS</h2>
            <a href="{{ route('students.create') }}" class="hall-enter-btn" style="padding: 0.75rem 1.5rem; font-size: 0.7rem;">+ TAMBAH STUDENT</a>
        </div>
        <div class="grid-graduates">
            @forelse($students ?? [] as $student)
            <div class="grad-card">
                <div class="card-sidebar">
                    <div class="card-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                    <span class="card-tag">{{ $student->house }} // {{ $student->role }}</span>
                </div>
                <div class="card-image-wrapper">
                    <img src="{{ $student->photo ? asset('storage/'.$student->photo) : '' }}" alt="{{ $student->name }}" class="grad-image">
                </div>
                <div class="card-info">
                    <h3 class="card-name">{{ $student->name }}</h3>
                    <p class="card-quote">"{{ $student->quote }}"</p>
                    <div class="magic-stats">
                        <div class="stat-item">{{ $student->stat_label }}<span class="stat-value">{{ $student->stat_value }}</span></div>
                        <div class="stat-item">Core<span class="stat-value">{{ $student->core_skill }}</span></div>
                    </div>
                </div>
            </div>
            @empty
            <p style="color: var(--text-secondary); font-style: italic;">Belum ada student. Upload foto dulu.</p>
            @endforelse
        </div>
    </div>

    <!-- Library Section -->
    <section class="container library-section" id="library">
        <h2 class="library-title">The Grand Library of Memories</h2>
        <p class="library-description">Explore the archives of our journey, etched in the annals of time.</p>
        <div class="library-grid">
            <!-- Archive Card 1 -->
            <a href="{{ url('/archive/2023') }}" class="archive-card">
                <div class="archive-header">
                    <span class="archive-year">2023</span>
                    <h3 class="archive-title">First Code Spells</h3>
                </div>
                <p class="archive-text">The year we first conjured lines of code, turning abstract ideas into digital reality. Foundations were laid, and the magic began.</p>
            </a>
            <!-- Archive Card 2 -->
            <a href="{{ url('/archive/2024') }}" class="archive-card">
                <div class="archive-header">
                    <span class="archive-year">2024</span>
                    <h3 class="archive-title">Potions of Logic</h3>
                </div>
                <p class="archive-text">Diving deep into the intricate world of algorithms and data structures. Our minds sharpened, crafting elegant solutions to complex problems.</p>
            </a>
            <!-- Archive Card 3 -->
            <a href="{{ url('/archive/2025') }}" class="archive-card">
                <div class="archive-header">
                    <span class="archive-year">2025</span>
                    <h3 class="archive-title">Enchanting Frameworks</h3>
                </div>
                <p class="archive-text">Mastering the art of frameworks, building robust and scalable applications. Our projects took flight, imbued with advanced architectural magic.</p>
            </a>
            <!-- Archive Card 4 -->
            <a href="{{ url('/archive/2026') }}" class="archive-card">
                <div class="archive-header">
                    <span class="archive-year">2026</span>
                    <h3 class="archive-title">Graduation Gala</h3>
                </div>
                <p class="archive-text">The culmination of our magical journey. Ready to step into the world, armed with knowledge, skill, and an unbreakable bond.</p>
            </a>
        </div>
    </section>
    <!-- Magical Modal -->
    <div id="magical-modal" class="modal-overlay">
        <div class="modal-container">
            <button class="modal-close" onclick="closeModal()">&times;</button>
            <div class="modal-content">
                <div class="modal-left">
                    <div class="modal-image-frame">
                        <img id="modal-img" src="" alt="">
                    </div>
                </div>
                <div class="modal-right">
                    <span id="modal-tag" class="card-tag"></span>
                    <h2 id="modal-name" class="modal-name"></h2>
                    <div class="modal-quote-wrap">
                        <p id="modal-quote" class="card-quote"></p>
                    </div>
                    <div id="modal-stats" class="magic-stats active">
                        <!-- Stats will be cloned here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('magical-modal');
        const modalImg = document.getElementById('modal-img');
        const modalName = document.getElementById('modal-name');
        const modalTag = document.getElementById('modal-tag');
        const modalQuote = document.getElementById('modal-quote');
        const modalStats = document.getElementById('modal-stats');

        document.querySelectorAll('.grad-card').forEach(card => {
            card.addEventListener('click', () => {
                const name = card.querySelector('.card-name').innerText;
                const tag = card.querySelector('.card-tag').innerText;
                const quote = card.querySelector('.card-quote').innerText;
                const img = card.querySelector('.grad-image').src;
                const stats = card.querySelector('.magic-stats').innerHTML;

                modalImg.src = img;
                modalName.innerText = name;
                modalTag.innerText = tag;
                modalQuote.innerText = quote;
                modalStats.innerHTML = stats;

                modal.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            });
        });

        window.closeModal = function() {
            modal.classList.remove('is-open');
            document.body.style.overflow = 'auto';
        };

        modal.addEventListener('click', (e) => {
            if (e.target === modal) window.closeModal();
        });

        function scrollToHall() {
            document.getElementById('main-hall').scrollIntoView({ behavior: 'smooth' });
            document.querySelector('.great-hall-layer').style.opacity = '0.3';
            document.querySelector('.hall-entrance').style.pointerEvents = 'none';
        }

        // Generate magic dust
        const dustContainer = document.getElementById('magic-dust');
        for(let i=0; i<50; i++) {
            const dust = document.createElement('div');
            dust.className = 'dust-particle';
            dust.style.left = Math.random() * 100 + '%';
            dust.style.top = Math.random() * 100 + '%';
            dust.style.animationDelay = Math.random() * 5 + 's';
            dustContainer.appendChild(dust);
        }
    </script>
@endsection
