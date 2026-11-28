<style>
    .custom-rich-text h1 { font-size: 2.25rem !important; line-height: 2.5rem !important; font-weight: 700 !important; margin-top: 1.5rem !important; margin-bottom: 1rem !important; color: #0f172a !important; font-family: ui-serif, Georgia, Cambria, serif !important; }
    .custom-rich-text h2 { font-size: 1.875rem !important; line-height: 2.25rem !important; font-weight: 700 !important; margin-top: 1.5rem !important; margin-bottom: 0.75rem !important; color: #0f172a !important; font-family: ui-serif, Georgia, Cambria, serif !important; }
    .custom-rich-text h3 { font-size: 1.5rem !important; line-height: 2rem !important; font-weight: 600 !important; margin-top: 1.25rem !important; margin-bottom: 0.5rem !important; color: #1e293b !important; font-family: ui-serif, Georgia, Cambria, serif !important; }
    .custom-rich-text h4 { font-size: 1.25rem !important; line-height: 1.75rem !important; font-weight: 600 !important; margin-top: 1rem !important; margin-bottom: 0.5rem !important; color: #1e293b !important; }
    .custom-rich-text h5 { font-size: 1.125rem !important; line-height: 1.75rem !important; font-weight: 600 !important; margin-top: 0.75rem !important; margin-bottom: 0.25rem !important; }
    .custom-rich-text h6 { font-size: 1rem !important; line-height: 1.5rem !important; font-weight: 600 !important; margin-top: 0.75rem !important; margin-bottom: 0.25rem !important; }
    .custom-rich-text p { margin-bottom: 1.25rem !important; line-height: 1.75 !important; }
    .custom-rich-text ul { list-style-type: disc !important; padding-left: 1.5rem !important; margin-bottom: 1.25rem !important; }
    .custom-rich-text ol { list-style-type: decimal !important; padding-left: 1.5rem !important; margin-bottom: 1.25rem !important; }
    .custom-rich-text li { margin-bottom: 0.375rem !important; }
    .custom-rich-text blockquote { border-left: 4px solid #f59e0b !important; padding-left: 1rem !important; font-style: italic !important; margin-top: 1.25rem !important; margin-bottom: 1.25rem !important; color: #475569 !important; }
    .custom-rich-text img { max-width: 100% !important; height: auto !important; border-radius: 1rem !important; margin: 1.5rem auto !important; display: block !important; }
    .custom-rich-text iframe, .custom-rich-text video { max-width: 100% !important; border-radius: 1rem !important; margin: 1.5rem auto !important; }

    .btn-dynamic-primary { background-color: var(--brand-primary, #ea580c) !important; background-image: none !important; }
    .btn-dynamic-primary:hover { opacity: 0.9 !important; }
    .bg-dynamic-primary { background-color: var(--brand-primary, #ea580c) !important; }

    .custom-category-nav-wrapper { position: relative; margin-bottom: 2.5rem !important; border-bottom: 1px solid #e7e5e4 !important; padding-bottom: 1.25rem !important; }
    .custom-category-nav-container { display: flex; flex-direction: column; gap: 1.25rem; align-items: stretch; }
    @media (min-width: 1024px) { .custom-category-nav-container { flex-direction: row; align-items: flex-start; justify-content: space-between; gap: 2.5rem; } }

    .category-tabs-group { display: flex; flex-wrap: wrap; justify-content: flex-start !important; text-align: left !important; align-items: center; gap: 0.625rem; flex: 1 1 auto; min-width: 0; }
    .category-tab-btn { white-space: nowrap; border-radius: 9999px; padding: 0.5rem 1rem; font-size: 0.6875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; transition: all 0.2s ease; border: 1px solid #e7e5e4; cursor: pointer; }

    .menu-search-wrapper { position: relative; width: 100%; flex-shrink: 0; }
    @media (min-width: 1024px) { .menu-search-wrapper { width: 16rem; margin-top: 0.125rem; } }
    .menu-search-icon-container { position: absolute; top: 0; bottom: 0; left: 0; padding-left: 0.875rem; display: flex; align-items: center; pointer-events: none; color: #a8a29e; }
    .menu-search-svg { width: 0.875rem; height: 0.875rem; }
    .menu-search-input { width: 100%; padding-left: 2.25rem; padding-right: 2rem; padding-top: 0.5rem; padding-bottom: 0.5rem; background-color: #ffffff; color: #1c1917; font-size: 0.75rem; font-weight: 500; border-radius: 9999px; border: 1px solid #e7e5e4; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); transition: border-color 0.2s ease, box-shadow 0.2s ease; outline: none; }
    .menu-search-input::placeholder { color: #a8a29e; }
    .menu-search-input:focus { border-color: #f59e0b; box-shadow: 0 0 0 1px #f59e0b; }
    .menu-search-clear-btn { position: absolute; top: 0; bottom: 0; right: 0; padding-right: 0.75rem; display: flex; align-items: center; color: #a8a29e; background: transparent; border: none; cursor: pointer; transition: color 0.2s ease; }
    .menu-search-clear-btn:hover { color: #57534e; }
    .menu-search-empty-state { margin-top: 2rem; text-align: center; padding-top: 3rem; padding-bottom: 3rem; background-color: #ffffff; border-radius: 1rem; border: 1px solid rgba(231, 229, 228, 0.8); box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
    .menu-search-empty-text { color: #78716c; font-size: 0.875rem; }
    .menu-search-empty-query { font-weight: 600; color: #292524; }
    .menu-search-clear-link { margin-top: 0.75rem; font-size: 0.75rem; font-weight: 600; color: #d97706; text-transform: uppercase; letter-spacing: 0.05em; background: transparent; border: none; cursor: pointer; display: inline-block; }
    .menu-search-clear-link:hover { color: #b45309; }

    .specials-card-day-badge { position: absolute; top: 0.75rem; left: 0.75rem; margin-left: 0.5rem; background-color: #f59e0b; color: #0c0a09; font-weight: 700; font-size: 10px; text-transform: uppercase; padding: 0.25rem 0.625rem; border-radius: 9999px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1); z-index: 10; }
    .specials-card-price-badge { position: absolute; top: 0.75rem; right: 0.75rem; background-color: rgba(12, 10, 9, 0.9); backdrop-filter: blur(8px); color: #fde68a; font-weight: 500; font-size: 0.75rem; padding: 0.375rem 0.875rem; border-radius: 9999px; border: 1px solid #292524; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); z-index: 10; }
    .specials-day-banner { display: flex; flex-direction: column; align-items: flex-start; gap: 0.5rem; padding: 0.875rem 1.25rem; margin-bottom: 1.5rem; border-width: 1px; border-style: solid; border-radius: 1rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
    @media (min-width: 640px) { .specials-day-banner { flex-direction: row; align-items: center; justify-content: space-between; gap: 0; padding: 1rem 1.75rem; } }

    .specials-day-banner-left { display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem; padding-left: 0; }
    @media (min-width: 640px) { .specials-day-banner-left { padding-left: 0.5rem; } }
    .specials-today-badge { background-color: #0c0a09; color: #fbbf24; font-size: 9px; font-weight: 800; text-transform: uppercase; border-radius: 9999px; border: 1px solid rgba(251, 191, 36, 0.3); margin-left: 0; padding: 0.2rem 0.65rem; display: inline-block; white-space: nowrap; }
    @media (min-width: 640px) { .specials-today-badge { font-size: 10px; margin-left: 0.75rem; padding: 0.25rem 0.85rem; } }
    .specials-day-banner-right { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.1em; font-weight: 600; opacity: 0.85; padding-right: 0; }
    @media (min-width: 640px) { .specials-day-banner-right { font-size: 0.75rem; padding-right: 0.5rem; } }
    .specials-day-group-section { margin-top: 3.5rem; }
    .specials-day-group-section.is-first-section { margin-top: 0; }

    .hero-cta-btn, .hero-ex-btn { margin-top: -100px !important; z-index: 9 !important;}
    @media (max-width: 767px) {
        .hero-cta-btn, .hero-ex-btn { margin-top: -50px !important; }
        .hero-cta-btn { margin-bottom: 60px !important; }
    }
</style>