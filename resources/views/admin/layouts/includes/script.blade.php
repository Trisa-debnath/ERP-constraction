<!-- js link -->
    <script src="{{ asset('admin/js/dropdown.js') }}?v={{ rand(1000, 9999) }}"></script>
    <script src="{{ asset('admin/js/sidebar-collapsed.js') }}?v={{ rand(1000, 9999) }}"></script>
    <script src="{{ asset('admin/js/tab.js') }}?v={{ rand(1000, 9999) }}"></script>
    <script src="{{ asset('admin/js/modal.js') }}?v={{ rand(1000, 9999) }}"></script>
    <script src="{{ asset('admin/js/submenu.js') }}?v={{ rand(1000, 9999) }}"></script>

    <!-- SweetAlert2 -->
    <script src="{{ asset('admin/js/sweetalert2@11.js') }}"></script>
    <script src="{{ asset('admin/js/custom_sweetalert.js') }}"></script>
    <script src="{{ asset('admin/js/crud-operations.js') }}"></script>

    {{-- DataTables --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    {{-- Select2 --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {!! ToastMagic::scripts() !!}
    @stack('scripts')

    {{-- Generate unique toast token to prevent duplicate toasts on browser back/forward --}}
    @php
        $toastToken = uniqid('toast_', true);
        $successMessage = session()->pull('success');
        $errorMessage = session()->pull('error');
        $hasToast = $successMessage || $errorMessage || $errors->any();
    @endphp

    {{-- Store toast data for JavaScript to handle with deduplication --}}
    @if ($hasToast)
        <script>
            window.__TOAST_TOKEN__ = '{{ $toastToken }}';
            window.__TOAST_DATA__ = {
                success: {!! json_encode($successMessage) !!},
                error: {!! json_encode($errorMessage) !!},
                validation: {!! json_encode($errors->any() ? $errors->all() : []) !!}
            };
        </script>
    @endif

    {{-- Handle toast messages with deduplication to prevent repeat on browser back/forward --}}
    <script>
        (function() {
            // Check if we have toast data and it hasn't been shown yet
            if (typeof window.__TOAST_TOKEN__ !== 'undefined' && typeof window.__TOAST_DATA__ !== 'undefined') {
                var token = window.__TOAST_TOKEN__;
                var shownTokens = JSON.parse(sessionStorage.getItem('shown_toast_tokens') || '[]');

                // Check if this toast was already shown
                if (shownTokens.indexOf(token) === -1) {
                    // Mark as shown BEFORE showing (to prevent race conditions)
                    shownTokens.push(token);
                    // Keep only last 50 tokens to prevent storage bloat
                    if (shownTokens.length > 50) {
                        shownTokens = shownTokens.slice(-50);
                    }
                    sessionStorage.setItem('shown_toast_tokens', JSON.stringify(shownTokens));

                    // Show toasts using toastMagic
                    var data = window.__TOAST_DATA__;

                    if (data.validation && data.validation.length > 0) {
                        data.validation.forEach(function(error) {
                            if (typeof toastMagic !== 'undefined') {
                                toastMagic.error('Validation Error', error);
                            }
                        });
                    }

                    if (data.success) {
                        if (typeof toastMagic !== 'undefined') {
                            toastMagic.success('Success', data.success);
                        }
                    }

                    if (data.error) {
                        if (typeof toastMagic !== 'undefined') {
                            toastMagic.error('Error', data.error);
                        }
                    }
                }

                // Clean up
                delete window.__TOAST_TOKEN__;
                delete window.__TOAST_DATA__;
            }

            // Handle browser back/forward cache
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    // Page was loaded from bfcache - clear any pending toasts
                    var toastContainer = document.querySelector('.toast-container');
                    if (toastContainer) {
                        toastContainer.innerHTML = '';
                    }
                }
            });
        })();
    </script>

    {{-- sidebar search code --}}
    <script>
        (function() {
            function normalizeText(value) {
                return (value || '').replace(/\s+/g, ' ').trim().toLowerCase();
            }

            function initAdminSidebarSearch() {
                const searchInput = document.getElementById('adminSidebarSearchInput');
                const sidebar = document.querySelector('.rs-sidebar-wrapper');

                if (!searchInput || !sidebar || searchInput.dataset.sidebarSearchReady === '1') {
                    return;
                }

                searchInput.dataset.sidebarSearchReady = '1';

                const topLevelLists = Array.from(sidebar.querySelectorAll('.sidebar-list'));
                const sidebarGroups = Array.from(sidebar.querySelectorAll('.main-content > .item'));
                const topLevelItems = [];

                topLevelLists.forEach((list) => {
                    Array.from(list.children).forEach((item, index) => {
                        item.dataset.sidebarSearchOrder = String(index);
                        topLevelItems.push(item);

                        const submenu = Array.from(item.children).find((child) => child.classList &&
                            child.classList.contains('submenu'));
                        if (!submenu) {
                            return;
                        }

                        const submenuInner = submenu.querySelector('.submenu-inner');
                        if (!submenuInner) {
                            return;
                        }

                        Array.from(submenuInner.children).forEach((submenuItem, submenuIndex) => {
                            submenuItem.dataset.sidebarSearchOrder = String(submenuIndex);
                        });
                    });
                });

                function getDirectLink(item) {
                    return Array.from(item.children).find((child) => child.tagName === 'A') || null;
                }

                function getDirectSubmenu(item) {
                    return Array.from(item.children).find((child) => child.classList && child.classList.contains(
                        'submenu')) || null;
                }

                function resetSidebarSearch() {
                    sidebar.querySelectorAll('.sidebar-search-hidden').forEach((element) => {
                        element.classList.remove('sidebar-search-hidden');
                    });

                    sidebar.querySelectorAll('.sidebar-search-group-hidden').forEach((element) => {
                        element.classList.remove('sidebar-search-group-hidden');
                    });

                    sidebar.querySelectorAll('.sidebar-search-match').forEach((element) => {
                        element.classList.remove('sidebar-search-match');
                    });

                    topLevelLists.forEach((list) => {
                        Array.from(list.children)
                            .sort((a, b) => Number(a.dataset.sidebarSearchOrder || 0) - Number(b.dataset
                                .sidebarSearchOrder || 0))
                            .forEach((item) => list.appendChild(item));
                    });

                    topLevelItems.forEach((item) => {
                        const trigger = getDirectLink(item);
                        const submenu = getDirectSubmenu(item);
                        const submenuInner = submenu ? submenu.querySelector('.submenu-inner') : null;

                        if (submenuInner) {
                            Array.from(submenuInner.children)
                                .sort((a, b) => Number(a.dataset.sidebarSearchOrder || 0) - Number(b.dataset
                                    .sidebarSearchOrder || 0))
                                .forEach((submenuItem) => submenuInner.appendChild(submenuItem));
                        }

                        if (submenu) {
                            const hasActiveChild = !!submenu.querySelector('a.active');
                            submenu.classList.toggle('open', hasActiveChild);
                        }

                        if (trigger && trigger.classList.contains('active') && submenu) {
                            submenu.classList.add('open');
                        }
                    });
                }

                function runSidebarSearch(rawQuery) {
                    const query = normalizeText(rawQuery);

                    if (query.length < 3) {
                        resetSidebarSearch();
                        return;
                    }

                    resetSidebarSearch();

                    topLevelLists.forEach((list) => {
                        const items = Array.from(list.children);

                        items.forEach((item) => {
                            const trigger = getDirectLink(item);
                            const submenu = getDirectSubmenu(item);
                            const submenuInner = submenu ? submenu.querySelector('.submenu-inner') :
                                null;
                            const submenuItems = submenuInner ? Array.from(submenuInner.children) : [];
                            const triggerMatched = normalizeText(trigger ? trigger.textContent : '')
                                .includes(query);
                            let hasMatchingChild = false;

                            submenuItems.forEach((submenuItem) => {
                                const sublink = getDirectLink(submenuItem);
                                const isMatch = normalizeText(sublink ? sublink.textContent :
                                    '').includes(query);

                                submenuItem.dataset.sidebarSearchMatched = isMatch ? '1' : '0';
                                submenuItem.classList.toggle('sidebar-search-hidden', !isMatch);

                                if (sublink) {
                                    sublink.classList.toggle('sidebar-search-match', isMatch);
                                }

                                if (isMatch) {
                                    hasMatchingChild = true;
                                }
                            });

                            if (triggerMatched && submenuItems.length > 0) {
                                submenuItems.forEach((submenuItem) => {
                                    submenuItem.classList.remove('sidebar-search-hidden');
                                });
                            }

                            if (submenuInner) {
                                submenuItems
                                    .sort((a, b) => {
                                        const matchDiff = Number(b.dataset.sidebarSearchMatched ||
                                            0) - Number(a.dataset.sidebarSearchMatched || 0);

                                        if (matchDiff !== 0) {
                                            return matchDiff;
                                        }

                                        return Number(a.dataset.sidebarSearchOrder || 0) - Number(b
                                            .dataset.sidebarSearchOrder || 0);
                                    })
                                    .forEach((submenuItem) => submenuInner.appendChild(submenuItem));
                            }

                            const itemMatched = triggerMatched || hasMatchingChild;
                            item.dataset.sidebarSearchMatched = itemMatched ? '1' : '0';
                            item.classList.toggle('sidebar-search-hidden', !itemMatched);

                            if (trigger) {
                                trigger.classList.toggle('sidebar-search-match', itemMatched);
                            }

                            if (submenu) {
                                submenu.classList.toggle('open', itemMatched);
                            }
                        });

                        items
                            .sort((a, b) => {
                                const matchDiff = Number(b.dataset.sidebarSearchMatched || 0) - Number(a
                                    .dataset.sidebarSearchMatched || 0);

                                if (matchDiff !== 0) {
                                    return matchDiff;
                                }

                                return Number(a.dataset.sidebarSearchOrder || 0) - Number(b.dataset
                                    .sidebarSearchOrder || 0);
                            })
                            .forEach((item) => list.appendChild(item));
                    });

                    sidebarGroups.forEach((group) => {
                        const visibleItems = group.querySelectorAll(
                            '.sidebar-list > li:not(.sidebar-search-hidden)');
                        group.classList.toggle('sidebar-search-group-hidden', visibleItems.length === 0);
                    });
                }

                searchInput.addEventListener('input', function() {
                    runSidebarSearch(this.value);
                });
            }

            document.addEventListener('DOMContentLoaded', initAdminSidebarSearch);

            if (document.readyState === 'interactive' || document.readyState === 'complete') {
                setTimeout(initAdminSidebarSearch, 1);
            }
        })();
    </script>
