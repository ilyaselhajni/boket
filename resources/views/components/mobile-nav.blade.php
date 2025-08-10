<!-- Mobile Navigation Component -->
<style>
    /* Mobile Navigation Styles */
    .mobile-nav-toggle {
        display: none;
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        padding: 8px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .mobile-nav-toggle:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .mobile-nav-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(10px);
        z-index: 999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .mobile-nav-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .mobile-nav-menu {
        position: fixed;
        top: 0;
        right: -100%;
        width: 280px;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        backdrop-filter: blur(20px);
        border-left: 1px solid rgba(255, 255, 255, 0.1);
        z-index: 1000;
        transition: right 0.3s ease;
        overflow-y: auto;
    }

    .mobile-nav-menu.active {
        right: 0;
    }

    .mobile-nav-header {
        padding: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .mobile-nav-logo {
        display: flex;
        align-items: center;
        font-size: 20px;
        font-weight: 700;
        color: white;
    }

    .mobile-nav-logo img {
        height: 28px;
        width: auto;
        margin-right: 10px;
    }

    .mobile-nav-close {
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        padding: 8px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .mobile-nav-close:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .mobile-nav-links {
        padding: 20px 0;
    }

    .mobile-nav-links a {
        display: block;
        padding: 16px 20px;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-weight: 500;
        font-size: 16px;
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .mobile-nav-links a:hover,
    .mobile-nav-links a.active {
        color: white;
        background: rgba(255, 255, 255, 0.1);
        padding-left: 30px;
    }

    .mobile-nav-auth {
        padding: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        margin-top: auto;
    }

    .mobile-auth-buttons {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .mobile-btn-secondary,
    .mobile-btn-primary {
        padding: 12px 20px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 16px;
        font-weight: 600;
        text-align: center;
        transition: all 0.3s ease;
    }

    .mobile-btn-secondary {
        background: transparent;
        color: #fbbf24;
        border: 2px solid #fbbf24;
    }

    .mobile-btn-primary {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: white;
        border: none;
    }

    .mobile-btn-secondary:hover {
        background: rgba(251, 191, 36, 0.1);
    }

    .mobile-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
    }

    /* Show mobile nav on small screens */
    @media (max-width: 768px) {
        .mobile-nav-toggle {
            display: block;
        }

        .nav-links {
            display: none !important;
        }

        .user-menu .auth-buttons {
            display: none !important;
        }

        .user-menu .btn-primary {
            display: none !important;
        }
    }

    /* Prevent body scroll when menu is open */
    body.mobile-nav-open {
        overflow: hidden;
    }
</style>

<!-- Mobile Navigation Toggle Button -->
<button class="mobile-nav-toggle" id="mobileNavToggle">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="3" y1="6" x2="21" y2="6"></line>
        <line x1="3" y1="12" x2="21" y2="12"></line>
        <line x1="3" y1="18" x2="21" y2="18"></line>
    </svg>
</button>

<!-- Mobile Navigation Overlay -->
<div class="mobile-nav-overlay" id="mobileNavOverlay"></div>

<!-- Mobile Navigation Menu -->
<div class="mobile-nav-menu" id="mobileNavMenu">
    <div class="mobile-nav-header">
        <div class="mobile-nav-logo">
            <img src="/images/logo.png" alt="BOKET">
            BOKET
        </div>
        <button class="mobile-nav-close" id="mobileNavClose">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <div class="mobile-nav-links">
        <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
        <a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'active' : '' }}">Explore</a>
        <a href="{{ route('cabins') }}" class="{{ request()->routeIs('cabins') ? 'active' : '' }}">Cabins</a>
        <a href="{{ route('homes') }}" class="{{ request()->routeIs('homes') ? 'active' : '' }}">Homes</a>
        <a href="{{ route('unique.stays') }}" class="{{ request()->routeIs('unique.stays') ? 'active' : '' }}">Unique Stays</a>
        <a href="{{ route('become.host') }}" class="{{ request()->routeIs('become.host') ? 'active' : '' }}">Become a Host</a>
    </div>

    <div class="mobile-nav-auth">
        @auth
            <div class="mobile-auth-buttons">
                <a href="{{ route('dashboard') }}" class="mobile-btn-primary">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="mobile-btn-secondary" style="width: 100%; background: transparent;">Sign Out</button>
                </form>
            </div>
        @else
            <div class="mobile-auth-buttons">
                <a href="{{ route('login') }}" class="mobile-btn-secondary">Sign In</a>
                <a href="{{ route('register') }}" class="mobile-btn-primary">Sign Up</a>
            </div>
        @endauth
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileNavToggle = document.getElementById('mobileNavToggle');
    const mobileNavOverlay = document.getElementById('mobileNavOverlay');
    const mobileNavMenu = document.getElementById('mobileNavMenu');
    const mobileNavClose = document.getElementById('mobileNavClose');

    function openMobileNav() {
        mobileNavOverlay.classList.add('active');
        mobileNavMenu.classList.add('active');
        document.body.classList.add('mobile-nav-open');
    }

    function closeMobileNav() {
        mobileNavOverlay.classList.remove('active');
        mobileNavMenu.classList.remove('active');
        document.body.classList.remove('mobile-nav-open');
    }

    if (mobileNavToggle) {
        mobileNavToggle.addEventListener('click', openMobileNav);
    }

    if (mobileNavClose) {
        mobileNavClose.addEventListener('click', closeMobileNav);
    }

    if (mobileNavOverlay) {
        mobileNavOverlay.addEventListener('click', closeMobileNav);
    }

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeMobileNav();
        }
    });
});
</script>
