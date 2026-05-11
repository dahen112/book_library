{{-- Shared: genre pills, royal action buttons (used by books index & show). --}}
<style>
    .genre-pill {
        display: inline-block;
        padding: 0.28rem 0.75rem;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-radius: 999px;
        background: linear-gradient(180deg, rgba(30, 58, 95, 0.08) 0%, rgba(15, 23, 42, 0.06) 100%);
        color: #1e3a5f;
        border: 1px solid rgba(30, 58, 95, 0.18);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .genre-pill-lg {
        padding: 0.4rem 1rem;
        font-size: 0.8rem;
    }
    .btn-royal {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        border: none;
        border-radius: 10px;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.02em;
        text-decoration: none;
        padding: 0.4rem 0.7rem;
        line-height: 1;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.1), 0 1px 2px rgba(15, 23, 42, 0.06);
        transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        cursor: pointer;
    }
    .btn-royal:hover {
        transform: translateY(-1px);
        filter: brightness(1.03);
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.12), 0 2px 4px rgba(15, 23, 42, 0.08);
    }
    .btn-royal:focus-visible {
        outline: 2px solid rgba(201, 162, 39, 0.55);
        outline-offset: 2px;
    }
    .btn-royal-view {
        background: linear-gradient(180deg, #e0f2f1 0%, #b2dfdb 100%);
        color: #0d5c56;
        border: 1px solid rgba(13, 92, 86, 0.2);
    }
    .btn-royal-edit {
        background: linear-gradient(180deg, #fff8e6 0%, #f5e0a8 100%);
        color: #7a5a06;
        border: 1px solid rgba(201, 162, 39, 0.45);
    }
    .btn-royal-delete {
        background: linear-gradient(180deg, #fff1f2 0%, #fecdd3 100%);
        color: #9f1239;
        border: 1px solid rgba(190, 18, 60, 0.25);
    }
    @media (max-width: 767.98px) {
        .btn-royal .btn-royal-label {
            display: none;
        }
        .btn-royal {
            padding: 0.45rem;
        }
    }
</style>
