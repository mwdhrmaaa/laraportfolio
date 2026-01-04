@extends('layouts.public')

@section('title', 'Mahendra Wira Dharma - Portfolio')
@section('meta_description', 'Frontend developer & designer yang membuat antarmuka intuitif dan pengalaman digital bermakna.')

@section('content')
<!-- Header -->
<header class="header">
    <div class="container header-content">
        <a href="/" class="logo">
            <img src="/images/profile-red.png" alt="Mahendra" class="logo-image profile-clickable">
            <div class="logo-text">
                <h1>Mahendra Wira Dharma</h1>
                <p>Designer • Frontend Developer • Problem Solver</p>
            </div>
        </a>
        <nav class="nav">
            <a href="#projects">Proyek</a>
            <a href="#about">Tentang</a>
            <a href="#contact">Hubungi</a>
        </nav>
    </div>
</header>

<!-- Hero Section -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.25rem; align-items: start;">
            <!-- Hero Card -->
            <div class="hero-card">
                <h2>Halo, saya Mahendra.</h2>
                <p>Saya membuat antarmuka intuitif, website performa tinggi, dan pengalaman digital yang bermakna. Berikut beberapa proyek & kemampuan saya.</p>
                
                <div class="skills">
                    <a href="https://react.dev" class="skill-badge" target="_blank">React</a>
                    <a href="https://nextjs.org" class="skill-badge" target="_blank">Next.js</a>
                    <a href="https://laravel.com" class="skill-badge" target="_blank">Laravel</a>
                    <a href="https://developer.mozilla.org/en-US/docs/Learn/HTML" class="skill-badge" target="_blank">HTML & CSS</a>
                    <a href="https://www.figma.com" class="skill-badge" target="_blank">Figma</a>
                    <a href="https://tailwindcss.com" class="skill-badge" target="_blank">Tailwind</a>
                </div>
            </div>
            
            <!-- Sidebar Card -->
            <div class="sidebar-card">
                <img src="/images/profile-red.png" alt="Mahendra" class="profile-clickable">
                <h3>Mahendra</h3>
                <p>Frontend developer & designer</p>
                <a href="#contact" class="btn">Kirim pesan</a>
                <p class="sidebar-info">Lokasi • Indonesia • Tersedia untuk kontrak</p>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="section">
    <div class="container">
        <h2 class="section-title">Proyek Pilihan</h2>
        
        <div class="project-grid">
            @foreach($projects as $project)
                <div class="project-card" onclick="window.location='{{ $project->link ?? '#' }}'" style="cursor: pointer;">
                    <h3>{{ $project->title }}</h3>
                    <p>{{ $project->description }}</p>
                    <div class="project-tags">
                        @if(is_array($project->tags))
                            @foreach($project->tags as $tag)
                                <span class="tag">{{ $tag }}</span>
                            @endforeach
                        @endif
                    </div>
                </div>
            @endforeach

            @if($projects->isEmpty())
                <div style="grid-column: 1/-1; text-align: center; color: var(--color-text-secondary); padding: 4rem;">
                    <p>New projects coming soon.</p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="section">
    <div class="container">
        <h2 class="section-title">Tentang Saya</h2>
        
        <div class="project-card" style="max-width: 800px;">
            <p style="font-size: 1.125rem; color: var(--color-text-secondary); line-height: 1.8; margin-bottom: var(--spacing-md);">
                Saya adalah seorang developer yang passionate dalam menciptakan pengalaman digital yang bermakna. 
                Dengan pengalaman lebih dari 5 tahun di industri web development, saya fokus pada pembuatan aplikasi 
                yang tidak hanya indah secara visual, tetapi juga performant dan user-friendly.
            </p>
            <p style="font-size: 1.125rem; color: var(--color-text-secondary); line-height: 1.8; margin-bottom: var(--spacing-md);">
                Saya percaya bahwa teknologi harus melayani manusia, bukan sebaliknya. Oleh karena itu, setiap proyek 
                yang saya kerjakan selalu dimulai dengan memahami kebutuhan user dan business goals yang ingin dicapai.
            </p>
            <p style="font-size: 1.125rem; color: var(--color-text-secondary); line-height: 1.8;">
                Ketika tidak coding, saya senang eksplorasi teknologi baru, berkontribusi ke open source, 
                dan berbagi pengetahuan dengan komunitas developer.
            </p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section">
    <div class="container">
        <h2 class="section-title">Hubungi Saya</h2>
        
        <div style="max-width: 600px;">
            <div class="project-card">
                <h3 style="margin-bottom: var(--spacing-lg);">Info Kontak</h3>
                
                <div style="display: flex; flex-direction: column; gap: var(--spacing-md);">
                    <div>
                        <p style="color: var(--color-text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Email</p>
                        <a href="mailto:mwdhrmaaa@gmail.com" style="color: var(--color-text-primary); text-decoration: none; font-size: 1.125rem;">mwdhrmaaa@gmail.com</a>
                    </div>
                    
                    <div>
                        <p style="color: var(--color-text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Telepon</p>
                        <a href="tel:+6281234567890" style="color: var(--color-text-primary); text-decoration: none; font-size: 1.125rem;">+62 812 3456 7890</a>
                    </div>
                    
                    <div>
                        <p style="color: var(--color-text-muted); font-size: 0.875rem; margin-bottom: 0.5rem;">Social Media</p>
                        <div style="display: flex; gap: var(--spacing-md);">
                            <a href="https://linkedin.com" target="_blank" style="color: var(--color-text-secondary); text-decoration: none; transition: color var(--transition);" onmouseover="this.style.color='var(--color-text-primary)'" onmouseout="this.style.color='var(--color-text-secondary)'">LinkedIn</a>
                            <a href="https://github.com/mwdhrmaaa" target="_blank" style="color: var(--color-text-secondary); text-decoration: none; transition: color var(--transition);" onmouseover="this.style.color='var(--color-text-primary)'" onmouseout="this.style.color='var(--color-text-secondary)'">GitHub</a>
                            <a href="https://twitter.com" target="_blank" style="color: var(--color-text-secondary); text-decoration: none; transition: color var(--transition);" onmouseover="this.style.color='var(--color-text-primary)'" onmouseout="this.style.color='var(--color-text-secondary)'">Twitter</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container footer-content">
        <p>© 2026 Mahendra Wira Dharma. All rights reserved.</p>
        <div class="footer-links">
            <a href="#projects">Proyek</a>
            <a href="#about">Tentang</a>
            <a href="#contact">Hubungi</a>
        </div>
    </div>
</footer>
<!-- Profile Picture Modal -->
<div id="ppModal" class="pp-modal">
    <div class="pp-modal-content">
        <img id="ppModalImage" src="" alt="Profile Picture" class="pp-modal-image">
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const headerOffset = 80;
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Profile Picture Modal Logic (WhatsApp Style)
    const modal = document.getElementById('ppModal');
    const modalImg = document.getElementById('ppModalImage');
    const clickableImages = document.querySelectorAll('.profile-clickable');

    clickableImages.forEach(img => {
        img.addEventListener('click', function() {
            modal.classList.add('active');
            modalImg.src = this.src;
            document.body.style.overflow = 'hidden'; // Prevent scroll
        });
    });

    function closeModal() {
        modal.classList.remove('active');
        document.body.style.overflow = ''; // Restore scroll
    }

    modal.addEventListener('click', function(e) {
        if (e.target === modal || e.target.closest('.pp-modal-content')) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeModal();
        }
    });
</script>
@endpush
