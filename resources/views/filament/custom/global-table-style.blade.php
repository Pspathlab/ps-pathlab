<style>
/* Global table style: Ensure column headers and cell content never break/wrap into multiple lines across all tables */
.fi-ta-table,
.fi-ta-table th,
.fi-ta-table td,
.fi-ta-header-cell,
.fi-ta-header-cell-label,
.fi-ta-cell,
.fi-ta-text,
.fi-ta-table-column,
.fi-ta-badge,
.fi-ta-actions,
.fi-ta-actions-cell {
    white-space: nowrap !important;
    overflow-wrap: normal !important;
    word-break: keep-all !important;
    vertical-align: middle !important;
}

.fi-ta-table {
    width: max-content !important;
    min-width: 100% !important;
    table-layout: auto !important;
}

.fi-ta-content,
.fi-ta-table-container {
    width: 100% !important;
    overflow-x: auto !important;
    overflow-y: hidden !important;
    overscroll-behavior-x: contain;
    scrollbar-width: thin;
    -webkit-overflow-scrolling: touch;
}

/* Also ensure frontend bootstrap / standard data tables don't wrap column text inappropriately */
.table-responsive .table th,
.table-responsive .table td {
    white-space: nowrap !important;
}
</style>
