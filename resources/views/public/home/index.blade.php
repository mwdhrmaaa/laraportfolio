@extends('layouts.public')

@section('title', 'Mahendra Wira Dharma - Portfolio')
@section('meta_description', 'Frontend developer & designer yang membuat antarmuka intuitif dan pengalaman digital bermakna.')

@section('content')
<!-- Header -->
<header class="header">
    <div class="container header-content">
        <a href="/" class="logo">
            <img src="https://ui-avatars.com/api/?name=MW&background=8b4545&color=fff&size=80" alt="Mahendra" class="logo-image">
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
                <img src="https://ui-avatars.com/api/?name=Mahendra&background=8b4545&color=fff&size=160" alt="Mahendra">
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
        <div class="orbit-container">
            <h2 class="section-title">Proyek Pilihan</h2>
            
            <div class="project-grid">
                <!-- Project 1 -->
                <div class="project-card">
                    <h3>Dashboard Analitik</h3>
                    <p>Sistem dashboard real-time untuk visualisasi data operasi dan KPI dengan grafik interaktif.</p>
                    <div class="project-tags">
                        <span class="tag">React</span>
                        <span class="tag">D3.js</span>
                        <span class="tag">Node.js</span>
                    </div>
                </div>
                
                <!-- Project 2 -->
                <div class="project-card">
                    <h3>Situs E-commerce</h3>
                    <p>Platform e-commerce responsif dengan alur checkout yang dipercepat dan integrasi payment gateway.</p>
                    <div class="project-tags">
                        <span class="tag">Next.js</span>
                        <span class="tag">Stripe</span>
                        <span class="tag">PostgreSQL</span>
                    </div>
                </div>
                
                <!-- Project 3 -->
                <div class="project-card">
                    <h3>Landing Page Produk</h3>
                    <p>Landing page berkonversi tinggi untuk kampanye produk baru dengan A/B testing terintegrasi.</p>
                    <div class="project-tags">
                        <span class="tag">HTML</span>
                        <span class="tag">CSS</span>
                        <span class="tag">A/B Test</span>
                    </div>
                </div>
                
                <!-- Project 4 -->
                <div class="project-card">
                    <h3>Aplikasi Task Management</h3>
                    <p>Aplikasi manajemen tugas kolaboratif dengan real-time updates dan notifikasi.</p>
                    <div class="project-tags">
                        <span class="tag">Laravel</span>
                        <span class="tag">Vue.js</span>
                        <span class="tag">WebSocket</span>
                    </div>
                </div>
                
                <!-- Project 5 -->
                <div class="project-card">
                    <h3>Design System Library</h3>
                    <p>Library komponen UI yang accessible dan customizable untuk mempercepat development.</p>
                    <div class="project-tags">
                        <span class="tag">TypeScript</span>
                        <span class="tag">Storybook</span>
                        <span class="tag">CSS</span>
                    </div>
                </div>
                
                <!-- Project 6 -->
                <div class="project-card">
                    <h3>Portfolio CMS</h3>
                    <p>Content Management System khusus untuk portfolio dengan drag-and-drop editor.</p>
                    <div class="project-tags">
                        <span class="tag">Laravel</span>
                        <span class="tag">Livewire</span>
                        <span class="tag">SQLite</span>
                    </div>
                </div>
            </div>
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
</script>
@endpush
