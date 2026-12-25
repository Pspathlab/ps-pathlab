<style>
/* Modern Responsive Report Table Styles */
.fi-ta-table-container {
    overflow-x: auto !important;
    overflow-y: hidden !important;
    overscroll-behavior-x: contain;
    max-width: 100%;
    scrollbar-width: thin;
    scrollbar-color: rgba(156, 163, 175, 0.5) transparent;
    -webkit-overflow-scrolling: touch;
    border-radius: 0.75rem;
}

.fi-ta-table-container::-webkit-scrollbar {
    height: 6px;
}

.fi-ta-table-container::-webkit-scrollbar-thumb {
    background-color: rgba(156, 163, 175, 0.5);
    border-radius: 9999px;
}

.fi-ta-table {
    width: max-content !important;
    min-width: 100% !important;
    border-collapse: separate !important;
    table-layout: auto !important;
}

.fi-ta-table th,
.fi-ta-table td {
    white-space: nowrap !important;
    vertical-align: middle !important;
    overflow-wrap: normal !important;
    text-overflow: clip;
    overflow: visible;
}

.fi-ta-table tr {
    height: auto !important;
}

.fi-ta-table td,
.fi-ta-table th {
    font-size: clamp(0.72rem, 1.4vw, 0.875rem) !important;
    padding: 0.5rem 0.4rem !important;
    line-height: 1.25 !important;
    min-width: 95px;
}

.fi-ta-table th {
    border-right: 1px solid rgba(209, 213, 219, 0.8) !important;
    background-color: #f9fafb !important;
    font-weight: 600 !important;
}

.dark .fi-ta-table th {
    border-right: 1px solid rgba(75, 85, 99, 0.5) !important;
    background-color: #1f2937 !important;
}

.fi-ta-table th:last-child {
    border-right: none !important;
}

.fi-ta-text {
    padding-left: 0.25rem;
    padding-right: 0.25rem;
    padding-top: 0;
    padding-bottom: 0;
}

.fi-ta-table thead {
    position: sticky;
    top: 0;
    z-index: 9;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

@media (max-width: 767px) {
    .fi-ta-table {
        min-width: 100% !important;
    }

    .fi-ta-table td,
    .fi-ta-table th {
        padding: 0.35rem 0.25rem !important;
        min-width: 100px;
        font-size: 0.75rem !important;
    }
}
    /* Scrollable Bulk Actions Header */
    .fi-ta-header,
    .fi-ta-header-toolbar,
    .fi-ta-actions,
    .fi-ta-header-toolbar > div,
    .fi-ta-header-toolbar .flex {
        overflow-x: auto !important;
        flex-wrap: nowrap !important;
        scrollbar-width: thin;
        -webkit-overflow-scrolling: touch;
    }

    .fi-ta-header .fi-btn,
    .fi-ta-header-toolbar .fi-btn,
    .fi-ta-actions .fi-btn {
        white-space: nowrap !important;
        flex-shrink: 0 !important;
    }

    .fi-ta-header-toolbar::-webkit-scrollbar {
        height: 6px;
    }
    .fi-ta-header-toolbar::-webkit-scrollbar-thumb {
        background-color: rgba(156, 163, 175, 0.5);
        border-radius: 9999px;
    }
</style>
