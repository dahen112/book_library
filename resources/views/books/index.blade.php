@extends('layouts.app')

@section('title', 'Books — ' . config('app.name'))

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('books.partials.royal-book-ui-styles')
    <style>
        .books-royal-wrap {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
        }
        .books-royal-wrap .books-royal-heading {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            letter-spacing: -0.02em;
        }
        .books-royal-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.06), 0 2px 8px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .books-royal-card .card-body {
            background: #fff;
        }
        .books-royal-table-wrap {
            background: #fff;
            border-radius: 0 0 12px 12px;
        }
        .books-royal-wrap table.dataTable {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: separate !important;
            border-spacing: 0;
            background: #fff;
        }
        .books-royal-wrap table.dataTable thead th {
            font-family: 'Inter', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 0.68rem;
            font-weight: 600;
            color: #f8fafc;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            border: none;
            padding: 0.95rem 1rem;
            border-bottom: 2px solid rgba(201, 162, 39, 0.45);
            white-space: nowrap;
        }
        .books-royal-wrap table.dataTable thead th:first-child {
            border-radius: 0;
        }
        .books-royal-wrap table.dataTable tbody td {
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            vertical-align: middle;
            padding: 0.85rem 1rem;
            background: #fff;
            border-color: rgba(15, 23, 42, 0.06);
            border-left: 3px solid transparent;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .books-royal-wrap table.dataTable tbody tr {
            background: #fff;
        }
        .books-royal-wrap table.dataTable tbody tr:hover td {
            background: #f9fbfc;
            border-left-color: rgba(45, 149, 150, 0.55);
            box-shadow: inset 0 0 0 999px rgba(14, 165, 233, 0.035);
        }
        .books-royal-wrap table.dataTable.table-striped > tbody > tr:nth-of-type(odd) > td {
            background: #fcfcfd;
        }
        .books-royal-wrap table.dataTable.table-striped > tbody > tr:nth-of-type(odd):hover > td {
            background: #f7f9fb;
        }
        .books-royal-wrap table.dataTable tfoot th {
            font-family: 'Inter', sans-serif;
            padding: 0.5rem 0.65rem;
            background: #f8fafc;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
        }
        .books-royal-wrap table.dataTable tfoot input {
            font-family: 'Inter', sans-serif;
            border-radius: 8px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            font-size: 0.8rem;
        }
        .books-royal-wrap .dataTables_wrapper .dataTables_length,
        .books-royal-wrap .dataTables_wrapper .dataTables_filter,
        .books-royal-wrap .dataTables_wrapper .dataTables_info,
        .books-royal-wrap .dataTables_wrapper .dataTables_paginate {
            font-family: 'Inter', sans-serif;
            font-size: 0.85rem;
            padding: 0.75rem 1rem;
        }
        .books-royal-wrap .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid rgba(15, 23, 42, 0.15);
            padding: 0.35rem 0.75rem;
            margin-left: 0.5rem;
        }
        .books-royal-wrap .page-item .page-link {
            border-radius: 8px;
            margin: 0 2px;
        }
        .books-royal-wrap .btn-books-add {
            font-family: 'Inter', sans-serif;
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 0.02em;
            padding: 0.55rem 1.25rem;
            box-shadow: 0 4px 14px rgba(30, 58, 95, 0.25);
            background: linear-gradient(180deg, #1e3a5f 0%, #0f172a 100%);
            border: 1px solid rgba(201, 162, 39, 0.35);
        }
        .books-royal-wrap .btn-books-add:hover {
            filter: brightness(1.08);
        }
    </style>
@endpush

@section('content')
    <div class="books-royal-wrap">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 mb-1 fw-semibold books-royal-heading">Book management</h1>
                <p class="text-muted mb-0 small">
                    {{ __('Refined catalog with search, column filters, and sorting.') }}
                </p>
            </div>
            <a href="{{ route('books.create') }}" class="btn btn-primary btn-books-add">{{ __('Add book') }}</a>
        </div>

        <div class="card books-royal-card border-0">
            <div class="card-body p-0 books-royal-table-wrap">
                <div class="table-responsive">
                    <table id="books-table" class="table table-striped w-100 align-middle" style="width:100%">
                        <thead>
                        <tr>
                            <th>{{ __('Title') }}</th>
                            <th>{{ __('Author') }}</th>
                            <th>{{ __('Genre') }}</th>
                            <th>{{ __('ISBN') }}</th>
                            <th>{{ __('Description') }}</th>
                            <th class="text-end">{{ __('Actions') }}</th>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            const table = $('#books-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('books.data') }}",
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                order: [[0, 'asc']],
                autoWidth: false,
                columns: [
                    {data: 'title', name: 'title'},
                    {data: 'author', name: 'author'},
                    {data: 'genre', name: 'genre'},
                    {data: 'isbn', name: 'isbn'},
                    {data: 'description', name: 'description', orderable: false},
                    {data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end'}
                ],
                columnDefs: [
                    {
                        targets: [2, 5],
                        createdCell: function (td, cellData) {
                            $(td).html(cellData);
                        }
                    }
                ],
                language: {
                    search: 'Search:',
                    lengthMenu: 'Show _MENU_ books',
                    info: 'Showing _START_ to _END_ of _TOTAL_ books',
                    infoEmpty: 'No books found',
                    zeroRecords: 'No matching books',
                    processing: '<span class="spinner-border spinner-border-sm" style="color:#1e3a5f" role="status"></span> Loading…'
                }
            });

            table.columns().every(function () {
                const column = this;
                const idx = column.index();
                if (idx === 5) {
                    $(column.footer()).html('');
                    return;
                }
                const input = $('<input type="text" class="form-control form-control-sm" placeholder="Filter" />');
                $(column.footer()).html(input);
                input.on('keyup change clear', function () {
                    if (column.search() !== this.value) {
                        column.search(this.value).draw();
                    }
                });
            });
        });
    </script>
@endpush
