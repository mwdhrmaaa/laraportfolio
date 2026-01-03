@extends('layouts.public')

@section('title', 'Home - Portfolio')
@section('meta_description', 'Welcome to my portfolio. Explore my projects, skills, and get in touch.')

@section('content')
<!-- Hero Section -->
<section class="section gradient-bg" style="min-height: 100vh; display: flex; align-items: center;">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto; text-align: center;">
            <div class="fade-in-up" style="animation-delay: 0.1s;">
                <p style="color: var(--color-accent-primary); font-weight: 600; font-size: 1.125rem; margin-bottom: 1rem;">
                    👋 Welcome to my portfolio
                </p>
            </div>
            
            <h1 class="heading-xl fade-in-up" style="animation-delay: 0.2s; margin-bottom: 1.5rem;">
                Building <span class="text-gradient">Digital Experiences</span> That Matter
            </h1>
            
            <p class="body-lg fade-in-up" style="animation-delay: 0.3s; margin-bottom: 2.5rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Full-stack developer passionate about creating elegant solutions to complex problems. 
                Specialized in Laravel, modern JavaScript, and scalable architecture.
            </p>
            
            <div class="fade-in-up" style="animation-delay: 0.4s; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="#projects" class="btn btn-primary">
                    View Projects
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.16669 10H15.8334M15.8334 10L10 4.16669M15.8334 10L10 15.8334" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
                <a href="#contact" class="btn btn-outline">Get In Touch</a>
            </div>
        </div>
    </div>
    
    <!-- Floating Elements -->
    <div style="position: absolute; top: 20%; right: 10%; width: 100px; height: 100px; background: radial-gradient(circle, rgba(139, 92, 246, 0.3), transparent); border-radius: 50%; filter: blur(40px);" class="animate-float"></div>
    <div style="position: absolute; bottom: 20%; left: 10%; width: 150px; height: 150px; background: radial-gradient(circle, rgba(236, 72, 153, 0.3), transparent); border-radius: 50%; filter: blur(40px); animation-delay: 2s;" class="animate-float"></div>
</section>

<!-- About Section -->
<section id="about" class="section" style="background-color: var(--color-bg-secondary);">
    <div class="container">
        <div style="max-width: 900px; margin: 0 auto;">
            <h2 class="heading-lg" style="text-align: center; margin-bottom: 3rem;">
                About <span class="text-gradient">Me</span>
            </h2>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center;">
                <div>
                    <p class="body-lg" style="margin-bottom: 1.5rem;">
                        I'm a passionate developer with a keen eye for detail and a love for clean, maintainable code. 
                        My journey in tech started with curiosity and evolved into a career building impactful digital solutions.
                    </p>
                    <p class="body-lg">
                        I believe in the power of technology to solve real-world problems and create meaningful experiences. 
                        When I'm not coding, you'll find me exploring new technologies, contributing to open source, or sharing knowledge with the community.
                    </p>
                </div>
                
                <div class="glass-card">
                    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; color: var(--color-accent-primary);">Quick Facts</h3>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem;">
                        <li style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: var(--color-accent-secondary);">▹</span>
                            <span>5+ years of experience</span>
                        </li>
                        <li style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: var(--color-accent-secondary);">▹</span>
                            <span>20+ projects completed</span>
                        </li>
                        <li style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: var(--color-accent-secondary);">▹</span>
                            <span>Open source contributor</span>
                        </li>
                        <li style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: var(--color-accent-secondary);">▹</span>
                            <span>Lifelong learner</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section id="projects" class="section">
    <div class="container">
        <h2 class="heading-lg" style="text-align: center; margin-bottom: 3rem;">
            Featured <span class="text-gradient">Projects</span>
        </h2>
        
        <div class="grid grid-3">
            <!-- Project Card 1 -->
            <div class="glass-card">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--color-accent-primary), var(--color-accent-secondary)); border-radius: var(--radius-lg); margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                    🚀
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 0.75rem;">E-Commerce Platform</h3>
                <p style="color: var(--color-text-secondary); margin-bottom: 1.5rem;">
                    Full-featured online store with payment integration, inventory management, and analytics dashboard.
                </p>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
                    <span style="padding: 0.25rem 0.75rem; background: rgba(99, 102, 241, 0.2); color: var(--color-accent-primary); border-radius: var(--radius-full); font-size: 0.875rem;">Laravel</span>
                    <span style="padding: 0.25rem 0.75rem; background: rgba(139, 92, 246, 0.2); color: var(--color-accent-secondary); border-radius: var(--radius-full); font-size: 0.875rem;">Vue.js</span>
                    <span style="padding: 0.25rem 0.75rem; background: rgba(236, 72, 153, 0.2); color: var(--color-accent-tertiary); border-radius: var(--radius-full); font-size: 0.875rem;">MySQL</span>
                </div>
                <a href="#" style="color: var(--color-accent-primary); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    View Project
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.16669 10H15.8334M15.8334 10L10 4.16669M15.8334 10L10 15.8334" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
            
            <!-- Project Card 2 -->
            <div class="glass-card">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--color-accent-secondary), var(--color-accent-tertiary)); border-radius: var(--radius-lg); margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                    📱
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 0.75rem;">Task Management App</h3>
                <p style="color: var(--color-text-secondary); margin-bottom: 1.5rem;">
                    Collaborative task manager with real-time updates, team workspaces, and productivity analytics.
                </p>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
                    <span style="padding: 0.25rem 0.75rem; background: rgba(99, 102, 241, 0.2); color: var(--color-accent-primary); border-radius: var(--radius-full); font-size: 0.875rem;">React</span>
                    <span style="padding: 0.25rem 0.75rem; background: rgba(139, 92, 246, 0.2); color: var(--color-accent-secondary); border-radius: var(--radius-full); font-size: 0.875rem;">Node.js</span>
                    <span style="padding: 0.25rem 0.75rem; background: rgba(236, 72, 153, 0.2); color: var(--color-accent-tertiary); border-radius: var(--radius-full); font-size: 0.875rem;">MongoDB</span>
                </div>
                <a href="#" style="color: var(--color-accent-primary); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    View Project
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.16669 10H15.8334M15.8334 10L10 4.16669M15.8334 10L10 15.8334" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
            
            <!-- Project Card 3 -->
            <div class="glass-card">
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--color-accent-tertiary), var(--color-accent-primary)); border-radius: var(--radius-lg); margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                    🎨
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 0.75rem;">Design System Library</h3>
                <p style="color: var(--color-text-secondary); margin-bottom: 1.5rem;">
                    Comprehensive component library with accessible, customizable UI components for rapid development.
                </p>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1.5rem;">
                    <span style="padding: 0.25rem 0.75rem; background: rgba(99, 102, 241, 0.2); color: var(--color-accent-primary); border-radius: var(--radius-full); font-size: 0.875rem;">TypeScript</span>
                    <span style="padding: 0.25rem 0.75rem; background: rgba(139, 92, 246, 0.2); color: var(--color-accent-secondary); border-radius: var(--radius-full); font-size: 0.875rem;">Storybook</span>
                    <span style="padding: 0.25rem 0.75rem; background: rgba(236, 72, 153, 0.2); color: var(--color-accent-tertiary); border-radius: var(--radius-full); font-size: 0.875rem;">CSS</span>
                </div>
                <a href="#" style="color: var(--color-accent-primary); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                    View Project
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.16669 10H15.8334M15.8334 10L10 4.16669M15.8334 10L10 15.8334" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="section" style="background-color: var(--color-bg-secondary);">
    <div class="container">
        <h2 class="heading-lg" style="text-align: center; margin-bottom: 3rem;">
            Tech <span class="text-gradient">Stack</span>
        </h2>
        
        <div class="grid grid-2" style="max-width: 900px; margin: 0 auto;">
            <!-- Backend -->
            <div class="glass-card">
                <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--color-accent-primary);">Backend</h3>
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">PHP</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">Laravel</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">Node.js</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">Express</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">MySQL</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">PostgreSQL</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">MongoDB</span>
                </div>
            </div>
            
            <!-- Frontend -->
            <div class="glass-card">
                <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--color-accent-secondary);">Frontend</h3>
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">JavaScript</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">TypeScript</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">React</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">Vue.js</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">Tailwind CSS</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">HTML/CSS</span>
                </div>
            </div>
            
            <!-- DevOps -->
            <div class="glass-card">
                <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--color-accent-tertiary);">DevOps & Tools</h3>
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">Git</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">Docker</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">CI/CD</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">AWS</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">Linux</span>
                </div>
            </div>
            
            <!-- Other -->
            <div class="glass-card">
                <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: var(--color-success);">Other Skills</h3>
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">REST APIs</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">GraphQL</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">Testing</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">Agile</span>
                    <span style="padding: 0.5rem 1rem; background: rgba(255, 255, 255, 0.05); border-radius: var(--radius-md); font-weight: 500;">UI/UX</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="contact" class="section gradient-bg">
    <div class="container">
        <div style="max-width: 700px; margin: 0 auto; text-align: center;">
            <h2 class="heading-lg" style="margin-bottom: 1.5rem;">
                Let's Build Something <span class="text-gradient">Amazing</span> Together
            </h2>
            <p class="body-lg" style="margin-bottom: 2.5rem;">
                I'm always open to discussing new projects, creative ideas, or opportunities to be part of your vision.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="mailto:hello@example.com" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.33331 5.83331L9.99998 10.8333L16.6666 5.83331M3.33331 14.1666H16.6666C17.5871 14.1666 18.3333 13.4204 18.3333 12.5V5.83331C18.3333 4.91284 17.5871 4.16665 16.6666 4.16665H3.33331C2.41284 4.16665 1.66665 4.91284 1.66665 5.83331V12.5C1.66665 13.4204 2.41284 14.1666 3.33331 14.1666Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Send Email
                </a>
                <a href="#" class="btn btn-outline">Download CV</a>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer style="background-color: var(--color-bg-secondary); padding: var(--spacing-xl) 0; border-top: 1px solid rgba(255, 255, 255, 0.1);">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <p style="color: var(--color-text-muted);">© 2026 Portfolio. All rights reserved.</p>
            <div style="display: flex; gap: 1.5rem;">
                <a href="#" style="color: var(--color-text-secondary); text-decoration: none; transition: color var(--transition-base);" onmouseover="this.style.color='var(--color-accent-primary)'" onmouseout="this.style.color='var(--color-text-secondary)'">GitHub</a>
                <a href="#" style="color: var(--color-text-secondary); text-decoration: none; transition: color var(--transition-base);" onmouseover="this.style.color='var(--color-accent-primary)'" onmouseout="this.style.color='var(--color-text-secondary)'">LinkedIn</a>
                <a href="#" style="color: var(--color-text-secondary); text-decoration: none; transition: color var(--transition-base);" onmouseover="this.style.color='var(--color-accent-primary)'" onmouseout="this.style.color='var(--color-text-secondary)'">Twitter</a>
            </div>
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
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Intersection Observer for fade-in animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all glass cards
    document.querySelectorAll('.glass-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
        observer.observe(card);
    });
</script>
@endpush
