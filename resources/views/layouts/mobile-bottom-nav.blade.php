<!-- BikriWorld Sticky Mobile Bottom Navigation Bar -->
<nav class="bw-mobile-bottom-nav" id="bwMobileBottomNav" aria-label="Mobile Navigation">
    <div class="bw-nav-container">
        
        <!-- 1. HOME TAB -->
        <a href="{{ route('website') }}" 
           class="bw-nav-item {{ (request()->routeIs('website') || request()->is('/')) ? 'active' : '' }}" 
           id="bwNavHome"
           aria-label="Home">
            <div class="bw-icon-box">
                <svg class="bw-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9.5L12 3l9 6.5v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <span class="bw-active-indicator"></span>
            </div>
            <span class="bw-nav-label">Home</span>
        </a>

        <!-- 2. SELL TAB (Signature Highlighted Action) -->
        <a href="{{ route('selling-category') }}" 
           class="bw-nav-item bw-nav-sell-item {{ (request()->routeIs('selling-category*') || request()->is('sell*') || request()->is('sell-old-used-product*') || request()->is('sell-used-device*') || request()->routeIs('devices*') || request()->routeIs('device*')) ? 'active' : '' }}" 
           id="bwNavSell"
           aria-label="Sell Devices">
            <div class="bw-icon-box">
                <svg class="bw-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <!-- Phone with currency/tag symbol -->
                    <rect x="5" y="2" width="14" height="20" rx="3" ry="3"/>
                    <line x1="12" y1="18" x2="12.01" y2="18" stroke-width="3"/>
                    <path d="M9.5 8h5"/>
                    <path d="M12 8v6"/>
                    <path d="M10 11.5c.8-.7 2.2-.7 3 0"/>
                </svg>
            </div>
            <span class="bw-nav-label bw-sell-label">Sell</span>
        </a>

        <!-- 3. BUY TAB -->
        <a href="{{ route('page','products') }}" 
           class="bw-nav-item {{ (request()->is('page','products')) ? 'active' : '' }}" 
           id="bwNavBuy"
           aria-label="Buy Gadgets">
            <div class="bw-icon-box">
                <svg class="bw-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                <span class="bw-active-indicator"></span>
            </div>
            <span class="bw-nav-label">Buy</span>
        </a>

        <!-- 4. PROFILE TAB -->
        @auth
            <a href="{{ route('dashboard') }}" 
               class="bw-nav-item {{ (request()->routeIs('dashboard*') || request()->is('profile*')) ? 'active' : '' }}" 
               id="bwNavProfile"
               aria-label="User Profile">
                <div class="bw-icon-box">
                    <svg class="bw-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span class="bw-active-indicator"></span>
                </div>
                <span class="bw-nav-label">Profile</span>
            </a>
        @else
            <a href="#open-login-register-modal" 
               class="bw-nav-item open-login-register-modal" 
               id="bwNavProfileGuest"
               aria-label="Login or Sign Up">
                <div class="bw-icon-box">
                    <svg class="bw-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span class="bw-active-indicator"></span>
                </div>
                <span class="bw-nav-label">Profile</span>
            </a>
        @endauth

        <!-- 5. HAMBURGER MENU TAB -->
        <button type="button" 
                class="bw-nav-item bw-nav-menu-btn" 
                id="bwMobileMenuToggle" 
                aria-label="Toggle Navigation Menu">
            <div class="bw-icon-box">
                <div class="bw-burger-lines" id="bwBurgerLines">
                    <span class="bw-bar bw-bar-1"></span>
                    <span class="bw-bar bw-bar-2"></span>
                    <span class="bw-bar bw-bar-3"></span>
                </div>
                <span class="bw-active-indicator"></span>
            </div>
            <span class="bw-nav-label">Menu</span>
        </button>

    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuBtn = document.getElementById('bwMobileMenuToggle');
        if (!menuBtn) return;

        // Function to toggle the mobile menu drawer
        function toggleBikriWorldMobileMenu(e) {
            if (e) e.preventDefault();

            // Try existing header burger-icon first if present
            const headerBurger = document.querySelector('.header .burger-icon') || document.querySelector('.burger-icon');
            const mobileWrapper = document.querySelector('.mobile-header-active');
            const body = document.body;

            if (headerBurger && typeof jQuery !== 'undefined') {
                // If jQuery and existing handler is available, trigger click
                headerBurger.click();
            } else if (mobileWrapper) {
                // Direct fallback toggle
                mobileWrapper.classList.toggle('sidebar-visible');
                body.classList.toggle('mobile-menu-active');
                if (headerBurger) {
                    headerBurger.classList.toggle('burger-close');
                }
            }

            syncMenuBtnState();
        }

        // Sync hamburger button icon state with drawer visibility
        function syncMenuBtnState() {
            const mobileWrapper = document.querySelector('.mobile-header-active');
            const isOpen = mobileWrapper && (mobileWrapper.classList.contains('sidebar-visible') || document.body.classList.contains('mobile-menu-active'));
            if (isOpen) {
                menuBtn.classList.add('open', 'active');
            } else {
                menuBtn.classList.remove('open', 'active');
            }
        }

        menuBtn.addEventListener('click', toggleBikriWorldMobileMenu);

        // Also listen for clicks on overlays or close buttons to reset menuBtn state
        document.addEventListener('click', function (e) {
            if (e.target.closest('.mobile-menu-close') || e.target.closest('.body-overlay-1') || e.target.closest('.burger-icon')) {
                setTimeout(syncMenuBtnState, 150);
            }
        });

        // Check initial state
        syncMenuBtnState();
    });
</script>
