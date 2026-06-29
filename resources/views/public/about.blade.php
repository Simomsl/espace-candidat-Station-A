@extends('layouts.public')

@section('title', __('About Our Incubation Program - Station A'))

@section('style')
<style>
    .about-header {
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.9) 100%), 
                    url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 5rem 0;
        text-align: center;
    }

    .team-card {
        background: white;
        border-radius: 16px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        overflow: hidden;
        transition: all 0.3s ease;
        text-align: center;
        padding: 2.5rem 2rem;
    }

    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
    }

    .team-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 1.5rem auto;
        border: 3px solid rgba(79, 70, 229, 0.1);
    }

    .timeline-steps {
        position: relative;
    }

    .timeline-step-card {
        background: white;
        border-radius: 16px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        padding: 2rem;
        height: 100%;
        position: relative;
    }

    .step-number {
        position: absolute;
        top: -1.5rem;
        left: 2rem;
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        background: var(--gradient-accent);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.2rem;
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
    }
</style>
@endsection

@section('content')

    <!-- About Header -->
    <section class="about-header">
        <div class="container">
            <h1 class="fw-extrabold text-white mb-3">{{ __('Empowering The Startups of Tomorrow') }}</h1>
            <p class="lead text-white-50 max-width-600 mx-auto">{{ __('Discover our mission, our curated selective process, and the elite mentors guiding our founders.') }}</p>
        </div>
    </section>

    <!-- Mission and Vision -->
    <section class="py-5 my-5">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 shadow-sm" alt="Our Team Working">
                </div>
                <div class="col-lg-6">
                    <span class="text-primary fw-bold text-uppercase tracking-wider">{{ __('Our Vision') }}</span>
                    <h2 class="fw-extrabold text-dark mt-2 mb-4">{{ __('Bridging the Gap Between Ambition and Traction') }}</h2>
                    <p class="text-muted mb-4">{{ __('Founded in 2022, Stantio A has incubated over 45 startups, securing seed support, professional business networks, and state-of-the-art administrative tools.') }}</p>
                    <p class="text-muted mb-4">{{ __('We believe that talent is globally distributed, but access to resources is not. Our web platform facilitates real-time candidature tracking, document submission, and close mentoring feedback loops for seamless progress reporting.') }}</p>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <h5 class="fw-bold text-dark"><i class="fa-solid fa-square-check text-cyan me-2"></i>{{ __('Structured Milestones') }}</h5>
                            <small class="text-muted">{{ __('Clear phases with direct evaluation gates.') }}</small>
                        </div>
                        <div class="col-sm-6">
                            <h5 class="fw-bold text-dark"><i class="fa-solid fa-square-check text-cyan me-2"></i>{{ __('Real-time Advising') }}</h5>
                            <small class="text-muted">{{ __('Interactive threads directly with selection leads.') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Incubation Steps -->
    <section class="py-5 bg-white border-top border-bottom border-slate-100">
        <div class="container">
            <div class="text-center max-width-600 mx-auto mb-5">
                <span class="text-primary fw-bold text-uppercase tracking-wider">{{ __('The Incubator Path') }}</span>
                <h2 class="fw-extrabold text-dark mt-2 mb-3">{{ __('Our 4-Stage Incubation Formula') }}</h2>
                <p class="text-muted">{{ __('A clear, objective, and structured path from review to company acceleration.') }}</p>
            </div>
            
            <div class="row g-5 mt-3">
                <div class="col-lg-3 col-md-6">
                    <div class="timeline-step-card">
                        <div class="step-number">{{ __('1') }}</div>
                        <h4 class="fw-bold mt-3 mb-3">{{ __('Submit Profile') }}</h4>
                        <p class="text-muted mb-0">{{ __('Register your user profile, outline your startup vision, and upload your pitch decks or documents.') }}</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="timeline-step-card">
                        <div class="step-number">{{ __('2') }}</div>
                        <h4 class="fw-bold mt-3 mb-3">{{ __('Board Review') }}</h4>
                        <p class="text-muted mb-0">{{ __('Our selective committee evaluates your submission, changes your status, and leaves feedback notes.') }}</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="timeline-step-card">
                        <div class="step-number">{{ __('3') }}</div>
                        <h4 class="fw-bold mt-3 mb-3">{{ __('Interactive Pitch') }}</h4>
                        <p class="text-muted mb-0">{{ __('Exchange chat messages, refine financial models, and address selective comments securely on our platform.') }}</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="timeline-step-card">
                        <div class="step-number">{{ __('4') }}</div>
                        <h4 class="fw-bold mt-3 mb-3">{{ __('Accelerate') }}</h4>
                        <p class="text-muted mb-0">{{ __('Once approved, gain access to incubation spaces, investment cycles, and scaling programs.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Elite Team/Mentors -->
    <!--
    <section class="py-5 my-5">
        <div class="container">
            <div class="text-center max-width-600 mx-auto mb-5">
                <span class="text-primary fw-bold text-uppercase tracking-wider">{{ __('The Selection Panel') }}</span>
                <h2 class="fw-extrabold text-dark mt-2 mb-3">{{ __('Meet Our Selection Committee') }}</h2>
                <p class="text-muted">{{ __('Active venture capitalists, tech executives, and product leaders guiding your company selection.') }}</p>
            </div>
            
            <div class="row g-4 mt-2">
                <div class="col-lg-4 col-md-6">
                    <div class="team-card">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80" class="team-avatar" alt="Dr. Sarah Jenkins">
                        <h4 class="fw-bold text-dark mb-1">{{ __('Dr. Sarah Jenkins') }}</h4>
                        <small class="text-primary fw-semibold d-block mb-3">{{ __('Managing Partner, Apex Ventures') }}</small>
                        <p class="text-muted mb-0">{{ __('Former selection VP at Y-Combinator, specializing in AI products and SaaS operations.') }}</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="team-card">
                        <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=300&q=80" class="team-avatar" alt="Marcus Vance">
                        <h4 class="fw-bold text-dark mb-1">{{ __('Marcus Vance') }}</h4>
                        <small class="text-primary fw-semibold d-block mb-3">{{ __('Chief Technology Advisor') }}</small>
                        <p class="text-muted mb-0">{{ __('Veteran architect who scaled product infra at Stripe and managed deep tech incubations.') }}</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="team-card">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=300&q=80" class="team-avatar" alt="Elena Rostova">
                        <h4 class="fw-bold text-dark mb-1">{{ __('Elena Rostova') }}</h4>
                        <small class="text-primary fw-semibold d-block mb-3">{{ __('Marketing Director & Mentor') }}</small>
                        <p class="text-muted mb-0">{{ __('Growth specialist with a history of scaling mobile fintech products from MVP to Series B.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>  -->

@endsection
